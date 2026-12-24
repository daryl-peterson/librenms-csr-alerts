<?php

namespace DRP\CsrAlerts\Tests;

use DRP\CsrAlerts\PluginSettings;
use PHPUnit\Framework\TestCase;

final class PluginSettingsTest extends TestCase
{
    public function testBothFiltersDefaultToEnabled(): void
    {
        self::assertSame(['respect_dependencies' => true, 'hide_unreachable' => true], PluginSettings::dependencies([]));
    }

    public function testCheckboxesCanBeDisabledIndependently(): void
    {
        foreach (['respect_dependencies', 'hide_unreachable'] as $key) {
            $options = PluginSettings::dependencies([$key => '0']);
            self::assertFalse($options[$key]);
            self::assertCount(1, array_filter($options));
        }
    }
}
