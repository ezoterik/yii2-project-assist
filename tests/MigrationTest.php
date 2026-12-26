<?php

declare(strict_types=1);

namespace Yii2ProjectAssist\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use yii\db\Command;
use yii\db\Connection;
use Yii2ProjectAssist\Console\Migration;

/**
 * Проверяет определения колонок и параметры создания таблиц без подключения к MySQL.
 */
final class MigrationTest extends TestCase
{
    public function testMysqlColumnHelpersPreserveTheirDefinitions(): void
    {
        $migration = $this->createMigration(new Connection(['dsn' => 'mysql:dbname=unused']));

        self::assertSame('boolean UNSIGNED NOT NULL DEFAULT \'0\'', (string) $migration->boolean());
        self::assertSame('VARBINARY(24)', (string) $migration->varbinary(24));
        self::assertSame('integer UNSIGNED', (string) $migration->unixTimestamp());
        self::assertSame('tinyint UNSIGNED NOT NULL', (string) $migration->enumInt());
    }

    /** @param list<string> $options */
    #[DataProvider('mysqlTableOptions')]
    public function testMysqlTableOptionsAreDefaultedOnlyWhenOmitted(array $options, string $expected): void
    {
        $connection = $this->createPartialMock(Connection::class, ['createCommand']);
        $connection->dsn = 'mysql:dbname=unused';
        $command = $this->createMock(Command::class);
        $columns = ['id' => 'integer'];

        $connection->expects(self::once())->method('createCommand')->willReturn($command);
        $command->expects(self::once())->method('createTable')->with('sample', $columns, $expected)->willReturnSelf();
        $command->expects(self::once())->method('execute')->willReturn(0);

        $migration = $this->createMigration($connection);
        $migration->createTable('sample', $columns, ...$options);

        self::assertFalse($connection->getIsActive());
    }

    /** @return iterable<string, array{list<string>, string}> */
    public static function mysqlTableOptions(): iterable
    {
        yield 'default' => [[], 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB'];
        yield 'explicit' => [['ENGINE=MyISAM'], 'ENGINE=MyISAM'];
    }

    private function createMigration(Connection $connection): Migration
    {
        /** Создает экземпляр базовой миграции без пользовательской схемы. */
        return new class (['db' => $connection, 'compact' => true]) extends Migration {
        };
    }
}
