<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_nodeform_ouroboros\Kernel;

use Drupal\Component\Utility\Html;
use Drupal\KernelTests\KernelTestBase;
use Drupal\node\Entity\Node;
use Drupal\node\Entity\NodeType;
use Drupal\Tests\user\Traits\UserCreationTrait;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Tests where the node forms go after they are submitted.
 */
#[Group('yse_nodeform_ouroboros')]
#[RunTestsInSeparateProcesses]
class RedirectTest extends KernelTestBase {

  use UserCreationTrait;

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'system',
    'user',
    'field',
    'filter',
    'text',
    'node',
    'yse_nodeform_ouroboros',
  ];

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('user');
    $this->installEntitySchema('node');
    $this->installSchema('node', ['node_access']);
    $this->installConfig(['system', 'user', 'filter', 'node']);
    foreach (['yse3_issue' => 'Issue', 'page' => 'Page'] as $type => $name) {
      NodeType::create(['type' => $type, 'name' => $name])->save();
    }
    $this->setUpCurrentUser([], [
      'access content',
      'create yse3_issue content',
      'edit own yse3_issue content',
      'create page content',
    ]);
  }

  /**
   * Opens a node form, presses a button and returns the response.
   */
  protected function submitNodeForm(string $path, array $query = [], string $button = 'Save', string $title = 'Example'): Response {
    $http_kernel = $this->container->get('http_kernel');
    $uri = $path . ($query ? '?' . http_build_query($query) : '');
    $response = $http_kernel->handle(Request::create($uri));
    $this->assertSame(200, $response->getStatusCode());

    $values = ['title[0][value]' => $title, 'op' => $button];
    $inputs = (new \DOMXPath(Html::load((string) $response->getContent())))->query('//form//input[@type="hidden"]');
    foreach ($inputs as $input) {
      $this->assertInstanceOf(\DOMElement::class, $input);
      $values[$input->getAttribute('name')] = $input->getAttribute('value');
    }
    parse_str(http_build_query($values), $post);
    return $http_kernel->handle(Request::create($uri, 'POST', $post));
  }

  /**
   * Asserts that a response redirects to a path.
   */
  protected function assertRedirectsTo(string $path, Response $response): void {
    $this->assertSame(303, $response->getStatusCode());
    $this->assertSame('http://localhost' . $path, $response->headers->get('Location'));
  }

  /**
   * Tests that a new issue is saved and leads to the content list.
   */
  public function testNewIssue(): void {
    $this->assertRedirectsTo('/admin/content', $this->submitNodeForm('/node/add/yse3_issue'));
    $this->assertSame('Example', Node::load(1)?->label());
  }

  /**
   * Tests that a destination in the address is ignored for a new issue.
   */
  public function testNewIssueDestination(): void {
    $response = $this->submitNodeForm('/node/add/yse3_issue', ['destination' => '/user']);
    $this->assertRedirectsTo('/admin/content', $response);
  }

  /**
   * Tests that previewing a new issue still works, and keeps the destination.
   */
  public function testNewIssuePreview(): void {
    $response = $this->submitNodeForm('/node/add/yse3_issue', ['destination' => '/user'], 'Preview');
    $this->assertSame(303, $response->getStatusCode());
    $this->assertMatchesRegularExpression('#^http://localhost/node/preview/[^/]+/full\?destination=/user$#', $response->headers->get('Location'));
    $this->assertNull(Node::load(1));
  }

  /**
   * Tests that a new issue that fails validation shows the form again.
   */
  public function testInvalidIssue(): void {
    $response = $this->submitNodeForm('/node/add/yse3_issue', title: '');
    $this->assertSame(200, $response->getStatusCode());
    $this->assertNull(Node::load(1));
  }

  /**
   * Tests that editing an existing issue is not affected.
   */
  public function testEditIssue(): void {
    $node = Node::create([
      'type' => 'yse3_issue',
      'title' => 'Before',
      'uid' => $this->container->get('current_user')->id(),
    ]);
    $node->save();
    $path = '/node/' . $node->id();
    $this->assertRedirectsTo($path, $this->submitNodeForm($path . '/edit'));
    $this->assertRedirectsTo('/user', $this->submitNodeForm($path . '/edit', ['destination' => '/user']));
  }

  /**
   * Tests that other content types are not affected.
   */
  public function testOtherContentType(): void {
    $this->assertRedirectsTo('/node/1', $this->submitNodeForm('/node/add/page'));
    $this->assertRedirectsTo('/user', $this->submitNodeForm('/node/add/page', ['destination' => '/user']));
  }

}
