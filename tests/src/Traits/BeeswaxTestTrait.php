<?php

declare(strict_types=1);

namespace Drupal\Tests\beeswax\Traits;

use Drupal\Core\Extension\ModuleInstallerInterface;
use Drupal\Core\Extension\ThemeInstallerInterface;
use Drupal\KernelTests\KernelTestBase;
use Drupal\Tests\BrowserTestBase;

/**
 * Provides helper methods for Beeswax's tests.
 *
 * @internal
 *   This is an internal part of Beeswax and may be changed or removed at any
 *   time without warning. External code should not touch this trait.
 */
trait BeeswaxTestTrait {

  /**
   * Installs Beeswax and its dependencies, and makes it the default theme.
   */
  private function setUpBeeswax(): void {
    assert($this instanceof BrowserTestBase || $this instanceof KernelTestBase);

    $this->container->get(ModuleInstallerInterface::class)->install(['canvas']);
    $this->container = $this->container->get('kernel')->getContainer();

    $this->container->get(ThemeInstallerInterface::class)->install(['beeswax']);
    $this->container = $this->container->get('kernel')->getContainer();

    $this->config('system.theme')->set('default', 'beeswax')->save();
  }

}
