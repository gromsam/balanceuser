<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Support\Money;
use PHPUnit\Framework\TestCase;

final class MoneyTest extends TestCase
{
    public function test_minor_to_display_inserts_comma_and_groups(): void
    {
        $this->assertSame('0,00', Money::minorToDisplay(0));
        $this->assertSame('10,50', Money::minorToDisplay(1050));
        $this->assertSame('1 030 000,00', Money::minorToDisplay(103_000_000));
    }

    public function test_decimal_input_to_minor(): void
    {
        $this->assertSame(1030000, Money::decimalInputToMinor('10300.00'));
        $this->assertSame(1030050, Money::decimalInputToMinor('10300,50'));
        $this->assertSame(15075, Money::decimalInputToMinor('150.75'));
    }
}
