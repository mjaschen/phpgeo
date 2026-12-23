<?php

declare(strict_types=1);

namespace Location\Formatter\Coordinate;

use InvalidArgumentException;
use Location\Coordinate;
use PHPUnit\Framework\TestCase;

class DecimalMinutesTest extends TestCase
{
    /**
     * @var DecimalMinutes
     */
    protected $formatter;

    protected function setUp(): void
    {
        $this->formatter = new DecimalMinutes();
    }

    /**
     * Tears down the fixture, for example, closes a network connection.
     * This method is called after a test is executed.
     */
    protected function tearDown(): void
    {
    }

    public function testSetUnitsUTF8(): void
    {
        $this->formatter->setUnits(DMS::UNITS_UTF8);

        $this->assertEquals(DMS::UNITS_UTF8, $this->formatter->getUnitType());
    }

    public function testSetUnitsASCII(): void
    {
        $this->formatter->setUnits(DMS::UNITS_ASCII);

        $this->assertEquals(DMS::UNITS_ASCII, $this->formatter->getUnitType());
    }

    public function testSetUnitsInvalidType(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid unit type');

        $this->formatter->setUnits('invalid');
    }

    public function testFormatDefaultSeparator(): void
    {
        $coordinate = new Coordinate(52.5, 13.5);

        $this->assertEquals('52° 30.000′ 013° 30.000′', $this->formatter->format($coordinate));
    }

    public function testFormatCustomSeparator(): void
    {
        $coordinate = new Coordinate(18.911306, - 155.678268);

        $this->formatter->setSeparator(', ');

        $this->assertEquals('18° 54.678′, -155° 40.696′', $this->formatter->format($coordinate));
    }

    public function testFormatCardinalLetters(): void
    {
        $coordinate = new Coordinate(18.911306, - 155.678268);

        $this->formatter->setSeparator(', ')->useCardinalLetters(true);

        $this->assertEquals('18° 54.678′ N, 155° 40.696′ W', $this->formatter->format($coordinate));
    }

    public function testFormatBothNegative(): void
    {
        $coordinate = new Coordinate(- 18.911306, - 155.678268);

        $this->formatter->setSeparator(', ');

        $this->assertEquals('-18° 54.678′, -155° 40.696′', $this->formatter->format($coordinate));
    }

    public function testFormatASCIIUnits(): void
    {
        $coordinate = new Coordinate(- 18.911306, - 155.678268);

        $this->formatter->setSeparator(', ')->setUnits(DMS::UNITS_ASCII);

        $this->assertEquals("-18° 54.678', -155° 40.696'", $this->formatter->format($coordinate));
    }

    public function testSetDigits(): void
    {
        $coordinate = new Coordinate(- 18.911306, - 155.678268);

        $this->formatter->setDigits(2);

        $this->assertEquals('-18° 54.68′ -155° 40.70′', $this->formatter->format($coordinate));
    }

    public function testWholeMinutesAreCarriedOverToDegrees(): void
    {
        $this->formatter->setDigits(0);

        $this->assertSame('19° 0′ -155° 41′', $this->formatter->format(new Coordinate(18.999999, -155.678268)));
    }

    public function testNegativeDigitsAreTreatedAsZero(): void
    {
        $coordinate = new Coordinate(18.911306, -155.999999);

        foreach ([-1, -2] as $digits) {
            $this->formatter->setDigits($digits);

            $this->assertSame('18° 55′ -156° 0′', $this->formatter->format($coordinate));
        }
    }

    public function testSetDecimalPoint(): void
    {
        $coordinate = new Coordinate(- 18.911306, - 155.678268);

        $this->formatter->setDecimalPoint(',');

        $this->assertEquals('-18° 54,678′ -155° 40,696′', $this->formatter->format($coordinate));
    }

    public function testMinutesAreCarriedOverToDegrees(): void
    {
        $coordinate = new Coordinate(18.999999, - 155.999999);

        $this->assertEquals('19° 0.000′ -156° 0.000′', $this->formatter->format($coordinate));

        $this->formatter->setDigits(4);

        $this->assertEquals('18° 59.9999′ -155° 59.9999′', $this->formatter->format($coordinate));
    }
}
