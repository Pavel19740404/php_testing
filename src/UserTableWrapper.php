<?php

namespace App;

interface TableWrapperInterface
{
    public function insert(array $values): void;
    public function update(int $id, array $values): array;
    public function delete(int $id): void;
    public function get(): array;
}

class UserTableWrapper implements TableWrapperInterface
{
    private array $rows = [];

    /**
     * @param array[column => row_value] $values
     */
    public function insert(array $values): void
    {
        $this->rows[] = $values;
    }

    public function update(int $id, array $values): array
    {
        if (!isset($this->rows[$id])) {
            throw new \InvalidArgumentException("Row with id $id not found");
        }
        $this->rows[$id] = array_merge($this->rows[$id], $values);
        return $this->rows[$id];
    }

    public function delete(int $id): void
    {
        if (!isset($this->rows[$id])) {
            throw new \InvalidArgumentException("Row with id $id not found");
        }
        unset($this->rows[$id]);
    }

    public function get(): array
    {
        return array_values($this->rows);
    }
}
