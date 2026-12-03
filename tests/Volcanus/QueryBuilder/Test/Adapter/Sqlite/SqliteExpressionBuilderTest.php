<?php
/**
 * Volcanus libraries for PHP 8.3~
 *
 * @copyright k-holy <k.holy74@gmail.com>
 * @license The MIT License (MIT)
 */

namespace Volcanus\QueryBuilder\Test\Adapter\Sqlite;

use PHPUnit\Framework\TestCase;
use Volcanus\QueryBuilder\Adapter\Sqlite\SqliteExpressionBuilder;

/**
 * Test for SqliteExpressionBuilder
 *
 * @author k.holy74@gmail.com
 */
class SqliteExpressionBuilderTest extends TestCase
{

    public function testResultColumn()
    {
        $builder = new SqliteExpressionBuilder();
        $this->assertEquals('name AS "alias"', $builder->resultColumn('name', 'alias'));
    }

    public function testResultColumnWithoutAlias()
    {
        $builder = new SqliteExpressionBuilder();
        $this->assertEquals('name', $builder->resultColumn('name'));
    }

    public function testResultColumnWithNullAlias()
    {
        $builder = new SqliteExpressionBuilder();
        $this->assertEquals('name', $builder->resultColumn('name', null));
    }

    public function testAsDate()
    {
        $builder = new SqliteExpressionBuilder();
        $this->assertEquals("strftime('%Y-%m-%d', name)", $builder->asDate('name'));
    }

    public function testAsTimestamp()
    {
        $builder = new SqliteExpressionBuilder();
        $this->assertEquals("strftime('%Y-%m-%d %H:%M:%S', name)", $builder->asTimestamp('name'));
    }


    public function testResultColumnEscapeAlias()
    {
        $builder = new SqliteExpressionBuilder();
        $this->assertEquals('users.name AS "a""b"', $builder->resultColumn('users.name', 'a"b'));
    }

    public function testAsTimestampFormatIsSupportedBySqlite()
    {
        $builder = new SqliteExpressionBuilder();
        $pdo = new \PDO('sqlite::memory:');
        $value = $pdo->query('SELECT ' . $builder->asTimestamp("'2013-01-02 03:04:05'"))->fetchColumn();
        $this->assertEquals('2013-01-02 03:04:05', $value);
    }

}
