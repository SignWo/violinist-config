<?php

namespace Violinist\Config\Tests;

use PHPUnit\Framework\TestCase;
use Violinist\Config\Config;

class MaximumUpdateRequestAgeTest extends TestCase
{
    public function testDefaultIsDisabled() : void
    {
        $config = new Config();

        self::assertSame('', $config->getMaximumUpdateRequestAge());
    }

    public function testCanBeConfigured() : void
    {
        $config = Config::createFromViolinistConfig((object) [
            'maximum_update_request_age' => '8w',
        ]);

        self::assertSame('8w', $config->getMaximumUpdateRequestAge());
    }

    public function testDaysWeeksAndMonthsAreSupported() : void
    {
        foreach (['14d', '8w', '3m'] as $value) {
            $config = Config::createFromViolinistConfig((object) [
                'maximum_update_request_age' => $value,
            ]);

            self::assertSame($value, $config->getMaximumUpdateRequestAge());
        }
    }

    public function testSurroundingWhitespaceIsIgnored() : void
    {
        $config = Config::createFromViolinistConfig((object) [
            'maximum_update_request_age' => ' 8w ',
        ]);

        self::assertSame('8w', $config->getMaximumUpdateRequestAge());
    }

    public function testInvalidValueIsIgnored() : void
    {
        foreach (['8 weeks', '8', 'w', '8y', '-8w', '1.5w'] as $value) {
            $config = Config::createFromViolinistConfig((object) [
                'maximum_update_request_age' => $value,
            ]);

            self::assertSame('', $config->getMaximumUpdateRequestAge(), $value);
        }
    }

    public function testZeroIsIgnored() : void
    {
        $config = Config::createFromViolinistConfig((object) [
            'maximum_update_request_age' => '0w',
        ]);

        self::assertSame('', $config->getMaximumUpdateRequestAge());
    }

    public function testNonStringIsIgnored() : void
    {
        foreach ([8, false, null, ['8w']] as $value) {
            $config = Config::createFromViolinistConfig((object) [
                'maximum_update_request_age' => $value,
            ]);

            self::assertSame('', $config->getMaximumUpdateRequestAge());
        }
    }
}
