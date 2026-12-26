<?php

declare(strict_types=1);

namespace Yii2ProjectAssist\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Yii;
use yii\web\ErrorHandler;
use Yii2ProjectAssist\Console\MigrateController;

/**
 * Проверяет совместимость поставляемых шаблонов с рендерингом Yii без БД и HTTP.
 */
final class YiiTemplateTest extends TestCase
{
    /**
     * @param list<string> $fields
     *
     * @throws \ParseError Если Yii сформировал синтаксически некорректный PHP.
     * @throws \ReflectionException Если изменился контракт генератора Yii.
     */
    #[DataProvider('migrationTemplates')]
    public function testMigrationTemplateGeneratesValidPhp(string $name, array $fields, string $operation): void
    {
        $app = Yii::$app;
        self::assertNotNull($app);
        $controller = new MigrateController('migrate', $app);
        $controller->fields = $fields;

        // Публичная команда create пишет файл. Здесь проверяем код до записи на диск.
        $generate = new \ReflectionMethod($controller, 'generateMigrationSourceCode');
        $source = $generate->invoke($controller, [
            'name' => $name,
            'className' => 'm260101_000000_' . $name,
            'namespace' => 'console\migrations',
        ]);

        self::assertIsString($source);
        self::assertNotEmpty(token_get_all($source, TOKEN_PARSE));
        self::assertStringContainsString('extends Migration', $source);

        $safeUp = strstr($source, 'public function safeDown(', true);
        self::assertIsString($safeUp);
        self::assertStringContainsString($operation, $safeUp);
    }

    /** @return iterable<string, array{string, list<string>, string}> */
    public static function migrationTemplates(): iterable
    {
        yield 'create table' => ['create_sample_table', ['label:string'], "\$this->createTable('{{%sample}}'"];
        yield 'foreign key in new table' => [
            'create_sample_table',
            ['label:string', 'type_id:integer:foreignKey(type id)'],
            '{{%fk-sample-type_id}}',
        ];
        yield 'drop table' => ['drop_sample_table', ['label:string'], "\$this->dropTable('{{%sample}}'"];
        yield 'add column' => [
            'add_label_column_to_sample_table',
            ['label:string'],
            "\$this->addColumn('{{%sample}}', 'label'",
        ];
        yield 'drop column' => [
            'drop_label_column_from_sample_table',
            ['label:string'],
            "\$this->dropColumn('{{%sample}}', 'label'",
        ];
    }

    public function testErrorHandlerTemplateRendersAnEscapedCallStackItem(): void
    {
        $handler = new ErrorHandler([
            'callStackItemView' => dirname(__DIR__) . '/src/views/errorHandler/callStackItem.php',
        ]);

        $html = $handler->renderCallStackItem(null, null, null, 'test<method>', [], 1);

        self::assertStringContainsString('call-stack-item', $html);
        self::assertStringContainsString('test&lt;method&gt;()', $html);
    }
}
