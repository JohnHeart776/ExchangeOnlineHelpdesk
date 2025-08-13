<?php

namespace Test\Unit\Core;

use PHPUnit\Framework\TestCase;

class DayNameHelperTest extends TestCase
{
    public function testGetDayNameGermanValid(): void
    {
        $this->assertSame('Montag', \DayNameHelper::getDayName(1, \DayNameHelper::LANG_GERMAN));
        $this->assertSame('Sonntag', \DayNameHelper::getDayName(0, \DayNameHelper::LANG_GERMAN));
        $this->assertSame('Sonntag', \DayNameHelper::getDayName(7, \DayNameHelper::LANG_GERMAN));
    }

    public function testGetDayNameEnglishValid(): void
    {
        $this->assertSame('Monday', \DayNameHelper::getDayName(1, \DayNameHelper::LANG_ENGLISH));
        $this->assertSame('Sunday', \DayNameHelper::getDayName(0, \DayNameHelper::LANG_ENGLISH));
        $this->assertSame('Sunday', \DayNameHelper::getDayName(7, \DayNameHelper::LANG_ENGLISH));
    }

    public function testGetDayNameInvalidLanguageThrows(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        \DayNameHelper::getDayName(1, 'xx');
    }

    public function testGetDayNameInvalidIndexThrows(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        \DayNameHelper::getDayName(8, \DayNameHelper::LANG_GERMAN);
    }

    public function testGetGermanDayNameFallback(): void
    {
        $this->assertSame('Unbekannt', \DayNameHelper::getGermanDayName(99));
    }

    public function testGetEnglishDayNameValidAndInvalid(): void
    {
        $this->assertSame('Monday', \DayNameHelper::getEnglishDayName(1));
        $this->expectException(\InvalidArgumentException::class);
        \DayNameHelper::getEnglishDayName(0);
    }

    public function testGetDateDayName(): void
    {
        $this->assertSame('monday', \DayNameHelper::getDateDayName(1));
        $this->assertSame('sunday', \DayNameHelper::getDateDayName(7));
        $this->assertSame('unknown', \DayNameHelper::getDateDayName(99));
    }

    public function testWeekNameToInt(): void
    {
        $this->assertSame(1, \DayNameHelper::weekNameToInt('Mon'));
        $this->assertSame(1, \DayNameHelper::weekNameToInt(' montag '));
        $this->assertSame(4, \DayNameHelper::weekNameToInt('Donnerstag'));
        $this->assertSame(7, \DayNameHelper::weekNameToInt('sonntag'));
        $this->assertSame(-1, \DayNameHelper::weekNameToInt('noday'));
    }

    public function testGetSupportedLanguages(): void
    {
        $langs = \DayNameHelper::getSupportedLanguages();
        sort($langs);
        $this->assertSame(['de', 'en'], $langs);
    }

    public function testIsValidDayIndex(): void
    {
        $this->assertTrue(\DayNameHelper::isValidDayIndex(0));
        $this->assertTrue(\DayNameHelper::isValidDayIndex(7));
        $this->assertFalse(\DayNameHelper::isValidDayIndex(-1));
        $this->assertFalse(\DayNameHelper::isValidDayIndex(8));
    }

    public function testNormalizeDayIndex(): void
    {
        $this->assertSame(0, \DayNameHelper::normalizeDayIndex(7));
        $this->assertSame(3, \DayNameHelper::normalizeDayIndex(3));
    }
}
