<?php

namespace Tests;

use App\UserTableWrapper;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class UserTableWrapperTest extends TestCase
{
    private UserTableWrapper $table;

    protected function setUp(): void
    {
        $this->table = new UserTableWrapper();
    }

    // =====================
    // insert()
    // =====================

    public static function insertProvider(): array
    {
        return [
            'single user' => [
                ['name' => 'Иван', 'email' => 'ivan@example.com'],
                1,
            ],
            'user with age' => [
                ['name' => 'Мария', 'email' => 'maria@example.com', 'age' => 25],
                1,
            ],
            'empty values' => [
                [],
                1,
            ],
        ];
    }

    #[DataProvider('insertProvider')]
    public function testInsertAddsRow(array $values, int $expectedCount): void
    {
        $this->table->insert($values);
        $this->assertCount($expectedCount, $this->table->get());
    }

    public function testInsertMultipleRows(): void
    {
        $this->table->insert(['name' => 'Иван']);
        $this->table->insert(['name' => 'Мария']);
        $this->table->insert(['name' => 'Пётр']);
        $this->assertCount(3, $this->table->get());
    }

    public function testInsertStoresCorrectValues(): void
    {
        $data = ['name' => 'Иван', 'email' => 'ivan@example.com'];
        $this->table->insert($data);
        $rows = $this->table->get();
        $this->assertEquals($data, $rows[0]);
    }

    // =====================
    // update()
    // =====================

    public static function updateProvider(): array
    {
        return [
            'update name' => [
                ['name' => 'Иван', 'email' => 'ivan@example.com'],
                0,
                ['name' => 'Иван Обновлённый'],
                'name',
                'Иван Обновлённый',
            ],
            'update email' => [
                ['name' => 'Мария', 'email' => 'old@example.com'],
                0,
                ['email' => 'new@example.com'],
                'email',
                'new@example.com',
            ],
        ];
    }

    #[DataProvider('updateProvider')]
    public function testUpdateChangesValue(
        array $initial,
        int $id,
        array $newValues,
        string $checkField,
        mixed $expectedValue
    ): void {
        $this->table->insert($initial);
        $result = $this->table->update($id, $newValues);
        $this->assertEquals($expectedValue, $result[$checkField]);
    }

    public function testUpdatePreservesOtherFields(): void
    {
        $this->table->insert(['name' => 'Иван', 'email' => 'ivan@example.com']);
        $result = $this->table->update(0, ['name' => 'Иван Новый']);
        $this->assertEquals('ivan@example.com', $result['email']);
    }

    public function testUpdateThrowsExceptionForInvalidId(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->table->update(999, ['name' => 'Тест']);
    }

    // =====================
    // delete()
    // =====================

    public static function deleteProvider(): array
    {
        return [
            'delete first row' => [
                [['name' => 'Иван'], ['name' => 'Мария']],
                0,
                1,
            ],
            'delete second row' => [
                [['name' => 'Иван'], ['name' => 'Мария'], ['name' => 'Пётр']],
                1,
                2,
            ],
        ];
    }

    #[DataProvider('deleteProvider')]
    public function testDeleteRemovesRow(array $initialRows, int $deleteId, int $expectedCount): void
    {
        foreach ($initialRows as $row) {
            $this->table->insert($row);
        }
        $this->table->delete($deleteId);
        $this->assertCount($expectedCount, $this->table->get());
    }

    public function testDeleteThrowsExceptionForInvalidId(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->table->delete(999);
    }

    // =====================
    // get()
    // =====================

    public static function getProvider(): array
    {
        return [
            'empty table' => [
                [],
                0,
            ],
            'one row' => [
                [['name' => 'Иван']],
                1,
            ],
            'three rows' => [
                [['name' => 'Иван'], ['name' => 'Мария'], ['name' => 'Пётр']],
                3,
            ],
        ];
    }

    #[DataProvider('getProvider')]
    public function testGetReturnsCorrectCount(array $rows, int $expectedCount): void
    {
        foreach ($rows as $row) {
            $this->table->insert($row);
        }
        $this->assertCount($expectedCount, $this->table->get());
    }

    public function testGetReturnsAllRows(): void
    {
        $this->table->insert(['name' => 'Иван']);
        $this->table->insert(['name' => 'Мария']);
        $rows = $this->table->get();
        $this->assertEquals('Иван', $rows[0]['name']);
        $this->assertEquals('Мария', $rows[1]['name']);
    }

    public function testGetReturnsEmptyArrayInitially(): void
    {
        $this->assertSame([], $this->table->get());
    }
}
