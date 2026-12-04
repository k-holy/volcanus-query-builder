<?php
/**
 * Volcanus libraries for PHP 8.3~
 *
 * @copyright k-holy <k.holy74@gmail.com>
 * @license The MIT License (MIT)
 */

namespace Volcanus\QueryBuilder\Test\Adapter\Mysql;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Volcanus\QueryBuilder\QueryBuilder;
use Volcanus\QueryBuilder\Adapter\Mysql\MysqlParameterBuilder;

use Volcanus\Database\Driver\Pdo\PdoDriver;
use Volcanus\Database\MetaData\MysqlMetaDataProcessor;

/**
 * Test for MysqlParameter
 *
 * @author k.holy74@gmail.com
 */
class MysqlParameterBuilderTest extends TestCase
{

    private static \PDO $pdo;

    private function getPdo(): \PDO
    {
        if (!isset(static::$pdo)) {
            static::$pdo = new \PDO('sqlite::memory:');
        }
        return static::$pdo;
    }

    public function testToText()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("'Foo'", $builder->toText('Foo'));
        $this->assertEquals("'''Foo'''", $builder->toText("'Foo'"));
    }

    public function testToTextNull()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('NULL', $builder->toText(null));
    }

    public function testToTextEmptyString()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('NULL', $builder->toText(''));
    }

    public function testToInt()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('1', $builder->toInt(1));
    }

    public function testToIntMin()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('-2147483648', $builder->toInt(QueryBuilder::MIN));
    }

    public function testToIntMax()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('2147483647', $builder->toInt(QueryBuilder::MAX));
    }

    public function testToIntNull()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('NULL', $builder->toInt(null));
    }

    public function testToIntEmptyString()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('NULL', $builder->toInt(''));
    }

    public function testToIntWithNullType()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('1', $builder->toInt(1, null));
    }

    public function testToTinyInt()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('1', $builder->toTinyInt(1));
    }

    public function testToTinyIntMin()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('-128', $builder->toTinyInt(QueryBuilder::MIN));
    }

    public function testToTinyIntMax()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('127', $builder->toTinyInt(QueryBuilder::MAX));
    }

    public function testToTinyIntNull()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('NULL', $builder->toTinyInt(null));
    }

    public function testToTinyIntEmptyString()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('NULL', $builder->toTinyInt(''));
    }

    public function testToSmallInt()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('1', $builder->toSmallInt(1));
    }

    public function testToSmallIntMin()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('-32768', $builder->toSmallInt(QueryBuilder::MIN));
    }

    public function testToSmallIntMax()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('32767', $builder->toSmallInt(QueryBuilder::MAX));
    }

    public function testToSmallIntNull()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('NULL', $builder->toSmallInt(null));
    }

    public function testToSmallIntEmptyString()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('NULL', $builder->toSmallInt(''));
    }

    public function testToMediumInt()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('1', $builder->toMediumInt(1));
    }

    public function testToMediumIntMin()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('-8388608', $builder->toMediumInt(QueryBuilder::MIN));
    }

    public function testToMediumIntMax()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('8388607', $builder->toMediumInt(QueryBuilder::MAX));
    }

    public function testToMediumIntNull()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('NULL', $builder->toMediumInt(null));
    }

    public function testToMediumIntEmptyString()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('NULL', $builder->toMediumInt(''));
    }

    public function testToBigInt()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('1', $builder->toBigInt(1));
    }

    public function testToBigIntMin()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('-9223372036854775808', $builder->toBigInt(QueryBuilder::MIN));
    }

    public function testToBigIntMax()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('9223372036854775807', $builder->toBigInt(QueryBuilder::MAX));
    }

    public function testToBigIntNull()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('NULL', $builder->toBigInt(null));
    }

    public function testToBigIntEmptyString()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('NULL', $builder->toBigInt(''));
    }

    public function testToFloat()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('1', $builder->toFloat(1));
    }

    public function testToFloatMin()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("'-3.402823466E+38'", $builder->toFloat(QueryBuilder::MIN));
    }

    public function testToFloatMax()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("'3.402823466E+38'", $builder->toFloat(QueryBuilder::MAX));
    }

    public function testToFloatNull()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('NULL', $builder->toFloat(null));
    }

    public function testToFloatEmptyString()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('NULL', $builder->toFloat(''));
    }

    public function testToFloatWithNullType()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('1', $builder->toFloat(1, null));
    }

    public function testToDateString()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("STR_TO_DATE('2013-01-02', '%Y-%m-%d')", $builder->ToDate('2013-01-02'));
    }

    public function testToDateArrayOfString()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("STR_TO_DATE('2013-01-02', '%Y-%m-%d')", $builder->ToDate(['2013', '01', '02']));
        $this->assertEquals("STR_TO_DATE('2013-01-02', '%Y-%m-%d')", $builder->ToDate(['2013', '1', '2']));
    }

    public function testToDateForArrayOfInt()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("STR_TO_DATE('2013-01-02', '%Y-%m-%d')", $builder->ToDate([2013, 1, 2]));
    }

    public function testToDateOmittedArrayOfInt()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("STR_TO_DATE('2013-01-01', '%Y-%m-%d')", $builder->ToDate([2013]));
    }

    public function testToDateEmptyArray()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('NULL', $builder->ToDate([]));
    }

    public function testToDateForDateTime()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("STR_TO_DATE('2013-01-02', '%Y-%m-%d')", $builder->ToDate(new \DateTime('2013-01-02')));
    }

    public function testToDateForDateTimeImmutable()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("STR_TO_DATE('2013-01-02', '%Y-%m-%d')", $builder->ToDate(new \DateTimeImmutable('2013-01-02')));
    }

    public function testToDateForUnixTimestamp()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("STR_TO_DATE('2013-01-02', '%Y-%m-%d')", $builder->ToDate(mktime(0, 0, 0, 1, 2, 2013)));
    }

    public function testToDateMin()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("STR_TO_DATE('1000-01-01', '%Y-%m-%d')", $builder->ToDate(QueryBuilder::MIN));
    }

    public function testToDateMax()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("STR_TO_DATE('9999-12-31', '%Y-%m-%d')", $builder->ToDate(QueryBuilder::MAX));
    }

    public function testToDateNow()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("CURDATE()", $builder->ToDate(QueryBuilder::NOW));
    }

    public function testToDateNull()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('NULL', $builder->ToDate(null));
    }

    public function testToDateEmptyString()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('NULL', $builder->ToDate(''));
    }

    public function testToDateRaiseExceptionWhenInvalidValue()
    {
        $this->expectException(\InvalidArgumentException::class);
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $builder->ToDate(new \stdClass());
    }

    public function testToTimestampString()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("STR_TO_DATE('2013-01-02 03:04:05', '%Y-%m-%d %H:%i:%s')", $builder->toTimestamp('2013-01-02 03:04:05'));
    }

    public function testToTimestampArrayOfString()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("STR_TO_DATE('2013-01-02 03:04:05', '%Y-%m-%d %H:%i:%s')", $builder->toTimestamp([
            '2013',
            '01',
            '02',
            '03',
            '04',
            '05',
        ]));
        $this->assertEquals("STR_TO_DATE('2013-01-02 03:04:05', '%Y-%m-%d %H:%i:%s')", $builder->toTimestamp([
            '2013',
            '1',
            '2',
            '3',
            '4',
            '5',
        ]));
    }

    public function testToTimestampArrayOfInt()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("STR_TO_DATE('2013-01-02 03:04:05', '%Y-%m-%d %H:%i:%s')", $builder->toTimestamp([
            2013,
            1,
            2,
            3,
            4,
            5,
        ]));
    }

    public function testToTimestampOmittedArrayOfInt()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("STR_TO_DATE('2013-01-01 00:00:00', '%Y-%m-%d %H:%i:%s')", $builder->toTimestamp([2013]));
    }

    public function testToTimestampEmptyArray()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('NULL', $builder->toTimestamp([]));
    }

    public function testToTimestampForDateTime()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("STR_TO_DATE('2013-01-02 03:04:05', '%Y-%m-%d %H:%i:%s')", $builder->toTimestamp(new \DateTime('2013-01-02 03:04:05')));
    }

    public function testToTimestampForDateTimeImmutable()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("STR_TO_DATE('2013-01-02 03:04:05', '%Y-%m-%d %H:%i:%s')", $builder->toTimestamp(new \DateTimeImmutable('2013-01-02 03:04:05')));
    }

    public function testToTimestampForUnixTimestamp()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("STR_TO_DATE('2013-01-02 03:04:05', '%Y-%m-%d %H:%i:%s')", $builder->toTimestamp(mktime(3, 4, 5, 1, 2, 2013)));
    }

    public function testToTimestampMin()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("STR_TO_DATE('1000-01-01 00:00:00', '%Y-%m-%d %H:%i:%s')", $builder->toTimestamp(QueryBuilder::MIN));
    }

    public function testToTimestampMax()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("STR_TO_DATE('9999-12-31 23:59:59', '%Y-%m-%d %H:%i:%s')", $builder->toTimestamp(QueryBuilder::MAX));
    }

    public function testToTimestampNow()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("NOW()", $builder->toTimestamp(QueryBuilder::NOW));
    }

    public function testToTimestampNull()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('NULL', $builder->toTimestamp(null));
    }

    public function testToTimestampEmptyString()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('NULL', $builder->toTimestamp(''));
    }

    public function testToTimestampRaiseExceptionWhenInvalidValue()
    {
        $this->expectException(\InvalidArgumentException::class);
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $builder->toTimestamp(new \stdClass());
    }

    public function testToTimeString()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("'03:04:05'", $builder->toTime('03:04:05'));
    }

    public function testToTimeArrayOfString()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("'03:04:05'", $builder->toTime(['03', '04', '05']));
        $this->assertEquals("'03:04:05'", $builder->toTime(['3', '4', '5']));
    }

    public function testToTimeArrayOfInt()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("'03:04:05'", $builder->toTime([3, 4, 5]));
    }

    public function testToTimeOmittedArrayOfInt()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("'03:00:00'", $builder->toTime([3]));
    }

    public function testToTimeEmptyArray()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('NULL', $builder->toTime([]));
    }

    public function testToTimeForDateTime()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("'03:04:05'", $builder->toTime(new \DateTime('2013-01-02 03:04:05')));
    }

    public function testToTimeForDateTimeImmutable()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("'03:04:05'", $builder->toTime(new \DateTimeImmutable('2013-01-02 03:04:05')));
    }

    public function testToTimeForUnixTimestamp()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("'03:04:05'", $builder->toTime(mktime(3, 4, 5, 1, 2, 2013)));
    }

    public function testToTimeMin()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("'00:00:00'", $builder->toTime(QueryBuilder::MIN));
    }

    public function testToTimeMax()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("'23:59:59'", $builder->toTime(QueryBuilder::MAX));
    }

    public function testToTimeNow()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("TIME(NOW())", $builder->toTime(QueryBuilder::NOW));
    }

    public function testToTimeNull()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('NULL', $builder->toTime(null));
    }

    public function testToTimeEmptyString()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('NULL', $builder->toTime(''));
    }

    public function testToTimeRaiseExceptionWhenInvalidValue()
    {
        $this->expectException(\InvalidArgumentException::class);
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $builder->toTime(new \stdClass());
    }

    public function testToBool()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('1', $builder->toBool(1));
        $this->assertEquals('0', $builder->toBool(0));
        $this->assertEquals('1', $builder->toBool(true));
        $this->assertEquals('0', $builder->toBool(false));
    }

    public function testToBoolMin()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('0', $builder->toBool(QueryBuilder::MIN));
    }

    public function testToBoolMax()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('1', $builder->toBool(QueryBuilder::MAX));
    }

    public function testToBoolNull()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('NULL', $builder->toBool(null));
    }

    public function testToBoolEmptyString()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('NULL', $builder->toBool(''));
    }

    public function testToGeometryFromString()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("ST_GeomFromText('POINT(139.744858 35.675888)')", $builder->toGeometry('139.744858 35.675888'));
    }

    public function testToGeometryFromArrayOfString()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("ST_GeomFromText('POINT(139.744858 35.675888)')", $builder->toGeometry([
            '139.744858',
            '35.675888',
        ]));
    }

    public function testToGeometryFromArrayOfFloat()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals("ST_GeomFromText('POINT(139.744858 35.675888)')", $builder->toGeometry([
            139.744858,
            35.675888,
        ]));
    }

    public function testToGeometryFromNull()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('NULL', $builder->toGeometry(null));
    }

    public function testToGeometryFromEmptyString()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('NULL', $builder->toGeometry(''));
    }

    public function testToGeometryFromEmptyArray()
    {
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $this->assertEquals('NULL', $builder->toGeometry([]));
    }

    public function testToGeometryRaiseExceptionWhenInvalidValue()
    {
        $this->expectException(\InvalidArgumentException::class);
        $builder = new MysqlParameterBuilder(
            new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor())
        );
        $builder->toGeometry(new \stdClass());
    }


    public function testToIntNumericString()
    {
        $builder = new MysqlParameterBuilder(new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor()));
        $this->assertEquals('123', $builder->toInt('123'));
        $this->assertEquals('-123', $builder->toInt('-123'));
        $this->assertEquals('123', $builder->toInt(' 123 '));
        $this->assertEquals('9223372036854775807', $builder->toBigInt('9223372036854775807'));
        $this->assertEquals('1', $builder->toInt('1.9'));
    }

    public function testToIntBool()
    {
        $builder = new MysqlParameterBuilder(new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor()));
        $this->assertEquals('1', $builder->toInt(true));
        $this->assertEquals('0', $builder->toInt(false));
    }

    public function testToIntNullString()
    {
        $builder = new MysqlParameterBuilder(new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor()));
        $this->assertEquals('NULL', $builder->toInt('NULL'));
    }

    #[DataProvider('provideInvalidNumbers')]
    public function testToIntRaiseExceptionWhenValueIsNotNumeric(mixed $value)
    {
        $this->expectException(\InvalidArgumentException::class);
        $builder = new MysqlParameterBuilder(new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor()));
        $builder->toInt($value);
    }

    #[DataProvider('provideInvalidNumbers')]
    public function testToFloatRaiseExceptionWhenValueIsNotNumeric(mixed $value)
    {
        $this->expectException(\InvalidArgumentException::class);
        $builder = new MysqlParameterBuilder(new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor()));
        $builder->toFloat($value);
    }

    public static function provideInvalidNumbers(): array
    {
        return [
            ['1 OR 1=1'],
            ['1; DROP TABLE users'],
            ['abc'],
            [[1]],
            [new \stdClass()],
            [INF],
            [NAN],
        ];
    }

    public function testToFloatNumericString()
    {
        $builder = new MysqlParameterBuilder(new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor()));
        $this->assertEquals('1.5', $builder->toFloat('1.5'));
        $this->assertEquals('-1.5E+3', $builder->toFloat('-1.5E+3'));
        $this->assertEquals('NULL', $builder->toFloat('NULL'));
    }

    public function testToDateEscapeString()
    {
        $builder = new MysqlParameterBuilder(new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor()));
        $this->assertEquals("STR_TO_DATE('2013-01-02'' OR 1=1 OR ''', '%Y-%m-%d')", $builder->toDate("2013-01-02' OR 1=1 OR '"));
    }

    public function testToTimestampEscapeString()
    {
        $builder = new MysqlParameterBuilder(new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor()));
        $this->assertEquals("STR_TO_DATE('2013-01-02'' OR 1=1 OR ''', '%Y-%m-%d %H:%i:%s')", $builder->toTimestamp("2013-01-02' OR 1=1 OR '"));
    }

    public function testToTimeEscapeString()
    {
        $builder = new MysqlParameterBuilder(new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor()));
        $this->assertEquals("'03:04:05'' OR 1=1 OR '''", $builder->toTime("03:04:05' OR 1=1 OR '"));
    }

    public function testToGeometryRaiseExceptionWhenCoordinatesAreNotNumeric()
    {
        $this->expectException(\InvalidArgumentException::class);
        $builder = new MysqlParameterBuilder(new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor()));
        $builder->toGeometry("139.744858 35.675888)'), (SELECT 1");
    }


    public function testToTextRaiseExceptionWhenValueIsNotFinite()
    {
        $this->expectException(\InvalidArgumentException::class);
        $builder = new MysqlParameterBuilder(new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor()));
        $builder->toText(NAN);
    }

    public function testToTextScalarValues()
    {
        $builder = new MysqlParameterBuilder(new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor()));
        $this->assertEquals("'1'", $builder->toText(1));
        $this->assertEquals("'1.5'", $builder->toText(1.5));
        $this->assertEquals("'1'", $builder->toText(true));
    }

    public function testToGeometryRaiseExceptionWhenCoordinatesAreNotFinite()
    {
        $this->expectException(\InvalidArgumentException::class);
        $builder = new MysqlParameterBuilder(new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor()));
        $builder->toGeometry([NAN, 35.675888]);
    }

    public function testToIntAcceptsStringable()
    {
        $builder = new MysqlParameterBuilder(new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor()));
        $this->assertEquals('123', $builder->toInt(self::createStringable('123')));
        $this->assertEquals('-1', $builder->toInt(self::createStringable(' -1 ')));
        $this->assertEquals('NULL', $builder->toInt(self::createStringable('')));
    }

    public function testToFloatAcceptsStringable()
    {
        $builder = new MysqlParameterBuilder(new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor()));
        $this->assertEquals('1.5', $builder->toFloat(self::createStringable('1.5')));
        $this->assertEquals('NULL', $builder->toFloat(self::createStringable('')));
    }

    #[DataProvider('provideInvalidNumericStringables')]
    public function testToIntRaiseExceptionWhenStringableIsNotNumeric(\Stringable $value)
    {
        $this->expectException(\InvalidArgumentException::class);
        $builder = new MysqlParameterBuilder(new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor()));
        $builder->toInt($value);
    }

    #[DataProvider('provideInvalidNumericStringables')]
    public function testToFloatRaiseExceptionWhenStringableIsNotNumeric(\Stringable $value)
    {
        $this->expectException(\InvalidArgumentException::class);
        $builder = new MysqlParameterBuilder(new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor()));
        $builder->toFloat($value);
    }

    public function testToGeometryAcceptsStringableCoordinates()
    {
        $builder = new MysqlParameterBuilder(new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor()));
        $this->assertEquals("ST_GeomFromText('POINT(139.691706 35.689487)')",
            $builder->toGeometry([self::createStringable('139.691706'), self::createStringable(' 35.689487 ')]));
    }

    public function testToGeometryRaiseExceptionWhenStringableCoordinateIsNotNumeric()
    {
        $this->expectException(\InvalidArgumentException::class);
        $builder = new MysqlParameterBuilder(new PdoDriver($this->getPdo(), new MysqlMetaDataProcessor()));
        $builder->toGeometry([self::createStringable('139.691706'), self::createStringable("35)'), ('0 0")]);
    }

    public static function provideInvalidNumericStringables(): array
    {
        return [
            [self::createStringable('1 OR 1=1')],
            [self::createStringable('1; DROP TABLE users')],
            [self::createStringable('abc')],
        ];
    }

    private static function createStringable(string $value): \Stringable
    {
        return new class($value) implements \Stringable {
            public function __construct(private string $value)
            {
            }

            public function __toString(): string
            {
                return $this->value;
            }
        };
    }

}
