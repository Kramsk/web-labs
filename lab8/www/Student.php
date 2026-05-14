<?php

declare(strict_types=1);

namespace App;

use InvalidArgumentException;
use PDO;

class Student
{
    public function __construct(
        private readonly PDO $pdo,
        private readonly string $table = 'students_test',
    ) {
    }

    public function add(string $name): string
    {
        $name = $this->normalizeName($name);

        $stmt = $this->pdo->prepare("INSERT INTO {$this->table} (name) VALUES (:name)");
        $stmt->execute(['name' => $name]);

        return "Student {$name} added";
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $stmt = $this->pdo->prepare("SELECT id, name, created_at FROM {$this->table} ORDER BY id ASC");
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function normalizeName(string $name): string
    {
        $name = trim($name);

        if ($name === '') {
            throw new InvalidArgumentException('Student name cannot be empty');
        }

        if (mb_strlen($name) > 100) {
            throw new InvalidArgumentException('Student name must be 100 characters or fewer');
        }

        return $name;
    }
}
