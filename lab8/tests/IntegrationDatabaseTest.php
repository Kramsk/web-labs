<?php

declare(strict_types=1);

use App\Student;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[Group('database')]
class IntegrationDatabaseTest extends TestCase
{
    private PDO $pdo;

    protected function setUp(): void
    {
        if (!extension_loaded('pdo_mysql')) {
            $this->markTestSkipped('pdo_mysql extension is not installed');
        }

        $this->pdo = $this->createConnection();
        $this->pdo->exec(
            'CREATE TABLE IF NOT EXISTS students_test (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )'
        );
        $this->pdo->exec('TRUNCATE TABLE students_test');
    }

    public function testStudentAddIncreasesRecordCount(): void
    {
        $student = new Student($this->pdo);

        $before = $this->countStudents();
        $result = $student->add('Ivan');
        $after = $this->countStudents();

        $this->assertSame('Student Ivan added', $result);
        $this->assertSame($before + 1, $after);
    }

    public function testStudentAddThrowsErrorForInvalidData(): void
    {
        $student = new Student($this->pdo);

        $this->expectException(InvalidArgumentException::class);
        $student->add('');
    }

    private function createConnection(): PDO
    {
        $host = $_ENV['DB_HOST'] ?? getenv('DB_HOST') ?: 'db';
        $database = $_ENV['DB_NAME'] ?? getenv('DB_NAME') ?: 'test_db';
        $user = $_ENV['DB_USER'] ?? getenv('DB_USER') ?: 'test_user';
        $password = $_ENV['DB_PASSWORD'] ?? getenv('DB_PASSWORD') ?: 'test_pass';
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $host, $database);

        try {
            return new PDO($dsn, $user, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $exception) {
            $this->markTestSkipped('Test database is not available: ' . $exception->getMessage());
        }
    }

    private function countStudents(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM students_test')->fetchColumn();
    }
}
