<?php

declare(strict_types=1);

namespace Location\Formatter\Coordinate;

use InvalidArgumentException;
use Location\Coordinate;
use PHPUnit\Framework\TestCase;

class DMSTest extends TestCase
{
    /**
     * @var DMS
     */
    protected $formatter;

    protected function setUp(): void
    {
        $this->formatter = new DMS();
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

        $this->assertEquals('52° 30′ 00″ 013° 30′ 00″', $this->formatter->format($coordinate));
    }

    public function testFormatCustomSeparator(): void
    {
        $coordinate = new Coordinate(18.911306, - 155.678268);

        $this->formatter->setSeparator(', ');

        $this->assertEquals('18° 54′ 41″, -155° 40′ 42″', $this->formatter->format($coordinate));
    }

    public function testFormatCardinalLetters(): void
    {
        $coordinate = new Coordinate(18.911306, - 155.678268);

        $this->formatter->setSeparator(', ')->useCardinalLetters(true);

        $this->assertEquals('18° 54′ 41″ N, 155° 40′ 42″ W', $this->formatter->format($coordinate));
    }

    public function testFormatBothNegative(): void
    {
        $coordinate = new Coordinate(- 18.911306, - 155.678268);

        $this->formatter->setSeparator(', ');

        $this->assertEquals('-18° 54′ 41″, -155° 40′ 42″', $this->formatter->format($coordinate));
    }

    public function testFormatASCIIUnits(): void
    {
        $coordinate = new Coordinate(- 18.911306, - 155.678268);

        $this->formatter->setSeparator(', ')->setUnits(DMS::UNITS_ASCII);

        $this->assertEquals("-18° 54' 41\", -155° 40' 42\"", $this->formatter->format($coordinate));
    }

    public function testExactMinuteIsFormattedWithZeroSeconds(): void
    {
        $this->assertSame('01° 01′ 00″ 000° 00′ 00″', $this->formatter->format(new Coordinate(1 + 1 / 60, 0)));
    }

    public function testDegreeCarryPreservesCardinalLetters(): void
    {
        $formatter = new DMS(useCardinalLetters: true);

        $this->assertSame(
            '19° 00′ 00″ S 156° 00′ 00″ W',
            $formatter->format(new Coordinate(-18.99999, -155.99999))
        );
    }

    public function testSecondsAreCarriedOverToMinutesAndDegrees(): void
    {
        $this->assertEquals(
            '19° 00′ 00″ -156° 00′ 00″',
            $this->formatter->format(new Coordinate(18.99999, -155.99999))
        );
        $this->assertEquals('18° 31′ 00″ -000° 01′ 00″', $this->formatter->format(new Coordinate(18.51666, -0.01666)));
        $this->assertEquals('90° 00′ 00″ 180° 00′ 00″', $this->formatter->format(new Coordinate(89.99999, 179.99999)));
    }
}
