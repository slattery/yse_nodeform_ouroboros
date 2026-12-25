<?php

declare(strict_types=1);

namespace Drupal\yse_nodeform_ouroboros\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\Core\Url;

/**
 * Hook implementations for yse_nodeform_ouroboros.
 */
class YseNodeformOuroborosHooks {

  use StringTranslationTrait;

  /**
   * Implements hook_help().
   */
  #[Hook('help')]
  public function help(string $route_name, RouteMatchInterface $route_match): ?string {
    if ($route_name !== 'help.page.yse_nodeform_ouroboros') {
      return NULL;
    }
    $topic = Url::fromRoute('help.help_topic', ['id' => 'yse_nodeform_ouroboros.adding_issues']);
    return '<h2>' . $this->t('About') . '</h2>'
      . '<p>' . $this->t('The YSE Nodeform Ouroboros module takes you to the content list after you save a new YSE3 issue. See <a href=":topic">Adding YSE3 issues</a> for details.', [':topic' => $topic->toString()]) . '</p>';
  }

}
