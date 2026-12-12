<?php

declare(strict_types=1);

namespace Drupal\Tests\beeswax\Kernel;

use Drupal\Core\Extension\ThemeExtensionList;
use Drupal\Core\Theme\Icon\Plugin\IconPackManagerInterface;
use Drupal\KernelTests\KernelTestBase;
use Drupal\Tests\beeswax\Traits\BeeswaxTestTrait;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests that all of Beeswax's icons are discoverable.
 */
#[Group('beeswax')]
#[RunTestsInSeparateProcesses]
final class IconsTest extends KernelTestBase {

  use BeeswaxTestTrait;

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['system'];

  /**
   * Tests that all Beeswax icons are discoverable.
   */
  public function testIconsAreDiscoverable(): void {
    $this->setUpBeeswax();

    $icons = $this->container->get(IconPackManagerInterface::class)
      ->getIcons();

    $icon_dir = implode('/', [
      $this->root,
      $this->container->get(ThemeExtensionList::class)->getPath('beeswax'),
      'icons/phosphor',
    ]);
    $dir = opendir($icon_dir);
    $this->assertIsResource($dir);

    while ($item = readdir($dir)) {
      if (str_starts_with($item, '.')) {
        continue;
      }
      $this->assertStringEndsWith('.svg', $item);
      $id = 'phosphor:' . substr($item, 0, -4);
      $this->assertSame($icon_dir . '/' . $item, $icons[$id]['absolute_path']);
    }
    closedir($dir);
  }

}
