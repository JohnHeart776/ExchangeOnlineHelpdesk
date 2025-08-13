<?php

namespace Test\Unit\Core;

use PHPUnit\Framework\TestCase;

class TicketNumberHelperTest extends TestCase
{
    public function testStringContainsTicketMarker(): void
    {
        $this->assertTrue(\TicketNumberHelper::stringContainsTicketMarker('Please refer to [[##ABCDEF##]] for details.'));
        $this->assertTrue(\TicketNumberHelper::stringContainsTicketMarker('[[##1234567890ABCDEF##]]'));
        $this->assertFalse(\TicketNumberHelper::stringContainsTicketMarker('No marker here'));
        $this->assertFalse(\TicketNumberHelper::stringContainsTicketMarker('[[##ghijkl##]]')); // not hex
    }

    public function testExtractTicketNumberFromString(): void
    {
        $this->assertSame('A1B2C3', \TicketNumberHelper::extractTicketNumberFromString('Ref [[##A1B2C3##]] end'));
        $this->assertNull(\TicketNumberHelper::extractTicketNumberFromString('Nothing to extract'));
    }

    /**
     * @runInSeparateProcess
     */
    public function testGetNextTicketNumberWhenNoExistingTickets(): void
    {
        // Stub global $d with no previous tickets
        global $d;
        $d = new class {
            public function get($q, $one)
            {
                return null; // simulate no rows
            }
        };

        $expected = date('Y') . '000001';
        $this->assertSame($expected, \TicketNumberHelper::getNextTicketNumber());
    }

    /**
     * @runInSeparateProcess
     */
    public function testGetNextTicketNumberWithExistingTicket(): void
    {
        // Stub global $d with last ticket hex number 00000A (10)
        global $d;
        $d = new class {
            public function get($q, $one)
            {
                return ['lastNum' => '00000A'];
            }
        };

        $expected = date('Y') . '00000B'; // 10 + 1 = 11 (hex B)
        $this->assertSame($expected, \TicketNumberHelper::getNextTicketNumber());
    }
}
