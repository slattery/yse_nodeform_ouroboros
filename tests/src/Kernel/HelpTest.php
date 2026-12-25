<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_nodeform_ouroboros\Kernel;

use Drupal\KernelTests\KernelTestBase;
use Drupal\Tests\user\Traits\UserCreationTrait;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use Symfony\Component\HttpFoundation\Request;

/**
 * Tests the module's help page and help topic.
 */
#[Group('yse_nodeform_ouroboros')]
#[RunTestsInSeparateProcesses]
class HelpTest extends KernelTestBase {

  use UserCreationTrait;

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'system',
    'user',
    'help',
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
    $this->installConfig(['system', 'user']);
    $this->setUpCurrentUser([], ['access help pages', 'access content overview']);
  }

  /**
   * Requests a page and returns its HTML.
   */
  protected function getPage(string $path): string {
    $response = $this->container->get('http_kernel')->handle(Request::create($path));
    $this->assertSame(200, $response->getStatusCode());
    return (string) $response->getContent();
  }

  /**
   * Tests that the help page links to the help topic.
   */
  public function testHelpPage(): void {
    $this->assertStringContainsString(
      'href="/admin/help/topic/yse_nodeform_ouroboros.adding_issues"',
      $this->getPage('/admin/help/yse_nodeform_ouroboros'),
    );
  }

  /**
   * Tests the help topic's link, and that it names the permission as core does.
   */
  public function testHelpTopic(): void {
    $html = $this->getPage('/admin/help/topic/yse_nodeform_ouroboros.adding_issues');
    $this->assertStringContainsString('Adding YSE3 issues', $html);
    $this->assertStringContainsString('<a href="/admin/content">Content</a>', $html);
    $permissions = $this->container->get('user.permissions')->getPermissions();
    $this->assertStringContainsString('<em>' . $permissions['access content overview']['title'] . '</em>', $html);
  }

}
