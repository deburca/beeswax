<?php

declare(strict_types=1);

namespace Drupal\Tests\beeswax\Functional;

use Drupal\canvas\Entity\ContentTemplate;
use Drupal\Core\Entity\FieldableEntityInterface;
use Drupal\beeswax\Hook\ThemeHooks;
use Drupal\Tests\BrowserTestBase;
use Drupal\Tests\beeswax\Traits\BeeswaxTestTrait;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests that Beeswax does not show the page title when Canvas renders it.
 */
#[Group('beeswax')]
#[CoversMethod(ThemeHooks::class, 'preprocessPage')]
#[RunTestsInSeparateProcesses]
class RenderedByCanvasTest extends BrowserTestBase {

  use BeeswaxTestTrait;

  /**
   * {@inheritdoc}
   */
  protected $defaultTheme = 'stark';

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['canvas', 'node'];

  /**
   * The CSS selector of the page title container in the main landmark.
   */
  private const string TITLE_CONTAINER = 'main .beeswax-page-head';

  /**
   * Tests entities rendered with and without a Canvas content template.
   */
  public function testContentTemplate(): void {
    $this->setUpBeeswax();

    $this->drupalCreateContentType(['type' => 'article']);
    $node = $this->drupalCreateNode(['type' => 'article', 'title' => 'Article']);
    $account = $this->drupalCreateUser(['access content', 'access user profiles']);
    $this->drupalLogin($account);

    foreach ([$node, $account] as $entity) {
      $this->assertTitleContainer($entity, TRUE);

      $template = ContentTemplate::create([
        'content_entity_type_id' => $entity->getEntityTypeId(),
        'content_entity_type_bundle' => $entity->bundle(),
        'content_entity_type_view_mode' => 'full',
        'component_tree' => [],
        'status' => FALSE,
      ]);
      $template->save();
      $this->assertTitleContainer($entity, TRUE);

      $template->enable()->save();
      $this->assertTitleContainer($entity, FALSE);
    }
  }

  /**
   * Asserts whether the page of an entity shows Beeswax's page head.
   *
   * @param \Drupal\Core\Entity\FieldableEntityInterface $entity
   *   The entity whose page to visit.
   * @param bool $expected
   *   Whether the title container should be shown.
   */
  private function assertTitleContainer(FieldableEntityInterface $entity, bool $expected): void {
    $this->drupalGet($entity->toUrl());
    $assert_session = $this->assertSession();
    $assert_session->statusCodeEquals(200);
    if ($expected) {
      $assert_session->elementExists('css', self::TITLE_CONTAINER);
    }
    else {
      $assert_session->elementNotExists('css', self::TITLE_CONTAINER);
    }
  }

}
