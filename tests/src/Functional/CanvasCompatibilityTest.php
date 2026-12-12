<?php

declare(strict_types=1);

namespace Drupal\Tests\beeswax\Functional;

use Drupal\canvas\ComponentIncompatibilityReasonRepository;
use Drupal\canvas\ComponentSource\ComponentSourceManager;
use Drupal\Tests\BrowserTestBase;
use Drupal\Tests\beeswax\Traits\BeeswaxTestTrait;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests Beeswax's compatibility with Canvas.
 */
#[Group('beeswax')]
#[RunTestsInSeparateProcesses]
class CanvasCompatibilityTest extends BrowserTestBase {

  use BeeswaxTestTrait;

  /**
   * {@inheritdoc}
   */
  protected $defaultTheme = 'stark';

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['canvas'];

  /**
   * Tests that all Beeswax SDCs are compatible with Canvas.
   */
  public function testBeeswaxComponentsAreCompatibleWithCanvas(): void {
    $this->setUpBeeswax();

    // Make Canvas check all SDCs. Installing a theme does not do that, and
    // neither does clearing the SDC plugin definitions.
    $this->container->get(ComponentSourceManager::class)->generateComponents();

    // Canvas does not offer obsolete SDCs, so it has a reason for hero-blog.
    $why_not = $this->container->get(ComponentIncompatibilityReasonRepository::class)
      ->getReasons();
    $this->assertSame(['sdc.beeswax.hero-blog'], array_keys($why_not['sdc'] ?? []));
  }

}
