# PHP Testing — TDD с PHPUnit

## Задание 2. Работа с TDD

Класс `UserTableWrapper` — обёртка над «таблицей» (массив в памяти) с реализацией интерфейса `TableWrapperInterface`.

## Установка и запуск

```bash
composer install
./vendor/bin/phpunit
```

## Покрытие кода

```bash
./vendor/bin/phpunit --coverage-text
```

## Структура

```
src/
  UserTableWrapper.php   — интерфейс + класс
tests/
  UserTableWrapperTest.php — тесты с дата-провайдерами
```
