# Yii2 Project Assist

Вспомогательные инструменты для проектов на Yii 2. [Лицензия MIT](LICENSE).
[Лицензия шаблонов Yii](THIRD_PARTY_NOTICES.md).

## Установка

Библиотеке нужны PHP `^8.2`, расширение `ext-pdo` и Yii `^2.0.55`. Пакет рассчитан на стабильные версии зависимостей.

В корневом `composer.json` приложения добавьте репозиторий Composer `https://asset-packagist.org` и разрешите плагин
`yiisoft/yii2-composer` в `config.allow-plugins`. Затем выполните:

```bash
composer require ezoterik/yii2-project-assist:^3.0
```

## Шаблоны миграций

В Yii 2 Advanced добавьте контроллер в `controllerMap` файла `console/config/main.php`.

```php
'controllerMap' => [
    'migrate' => [
        'class' => \Yii2ProjectAssist\Console\MigrateController::class,
    ],
],
```

По умолчанию контроллер задает `migrationPath = null` и использует пространство имен `console\migrations`. Для него
должен быть задан псевдоним `@console`, чтобы Yii мог найти каталог `@console/migrations`. Эти настройки определяют, где
Yii создает миграции и где ищет существующие.

В Yii 2 Basic для миграций без пространства имен добавьте в `config/console.php` следующую настройку.

```php
'controllerMap' => [
    'migrate' => [
        'class' => \Yii2ProjectAssist\Console\MigrateController::class,
        'migrationPath' => '@app/migrations',
        'migrationNamespaces' => [],
    ],
],
```

После этого `php yii migrate/create create_sample_table` использует шаблоны библиотеки.

## Переход с 2.x на 3.0

Обновите ограничения на `ezoterik/yii2-project-assist` в пакетах, которые еще требуют 2.x, перед установкой `^3.0` в
приложении.

В 3.0 удален устаревший `Yii2ProjectAssist\Console\BatchIteratorHelper`. Замените `processEach()` и `processBatch()`
циклами по `Query::each()` и `Query::batch()` в приложении или подключите отдельную библиотеку пакетной обработки. При
переносе явно ведите счетчики обработанных и измененных записей, если они нужны для отчета о ходе работы. Если объем
данных требует отключить буферизацию MySQL, передайте итератору отдельное небуферизованное соединение и используйте
другое соединение для запросов внутри цикла.

## Локальная разработка

Клонируйте репозиторий через Git. Архивы пакета не содержат Makefile и инструментов локальных проверок.

Для проверок нужны Docker с Compose, GNU Make и Python 3. Для прямой установки зависимостей разработки вне Docker Psalm
7 требует 64-битный PHP с актуальным патчем ветки 8.2 или более новой поддерживаемой ветки.

Перед `make setup` задайте отдельное имя проекта Compose для каждой рабочей копии. Используйте то же имя во всех сеансах
для этой копии.

```bash
export COMPOSE_PROJECT_NAME=yii2-project-assist-local
make setup
make test
```

`make setup` собирает образы PHP 8.2, 8.4, 8.5 и 8.6 и устанавливает зависимости для 8.2, 8.4 и 8.5. Исходники
подключаются к контейнерам только для чтения. Рабочие каталоги и зависимости каждой версии PHP находятся в отдельных
томах Compose. Локальный `vendor/` не используется.

`make help` показывает доступные команды. Например, `make update-php82` обновляет зависимости в томе PHP 8.2, а
`make test-php82` запускает PHPUnit на этой версии. Запускайте отдельные команды Make последовательно в пределах одной
рабочей копии. `make qa` сам координирует параллельные проверки и продолжает работу при сбоях отдельных проверок.

`make qa` сохраняет логи и `summary.json` в `var/qa/latest/`, заменяя результаты предыдущего запуска. Так же работают
`make validate`, `make lint` и `make test`. Блокировка `var/qa/qa.lock` предотвращает одновременные запуски этих
проверок. `make clean` под той же блокировкой удаляет только `var/qa/latest/`.

### PHP 8.6

Обычные проверки включают тест совместимости `make test-php86-compat`: PHPUnit выполняется на PHP 8.6 с зависимостями,
установленными на PHP 8.5. Строгую установку на PHP 8.6 пока блокирует зависимость Yii от HTML Purifier 4.19.1. Когда
зависимости смогут устанавливаться на PHP 8.6 без обхода требований платформы, запустите отдельную строгую проверку:

```bash
make install-php86
make qa-php86
```

## TODO

- [Свои шаблоны для Gii](https://github.com/yiisoft/yii2-gii/blob/master/docs/guide-ru/topics-creating-your-own-templates.md)
