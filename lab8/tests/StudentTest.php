<?php

declare(strict_types=1);

use App\Student;
use InvalidArgumentException;
use PDO;
use PDOStatement;
use PHPUnit\Framework\TestCase;

class StudentTest extends TestCase
{
    private PDO $pdoMock;

    private Student $student;

    protected function setUp(): void
    {
        $this->pdoMock = $this->createMock(PDO::class);
        $this->student = new Student($this->pdoMock);
    }

    public function testAddStudentReturnsExpectedMessage(): void
    {
        $statementMock = $this->createMock(PDOStatement::class);
        $statementMock
            ->expects($this->once())
            ->method('execute')
            ->with(['name' => 'Ivan'])
            ->willReturn(true);

        $this->pdoMock
            ->expects($this->once())
            ->method('prepare')
            ->with($this->stringContains('INSERT INTO students_test'))
            ->willReturn($statementMock);

        $result = $this->student->add('Ivan');

        $this->assertEquals('Student Ivan added', $result);
    }

    public function testGetAllReturnsArrayOfStudents(): void
    {
        $expectedStudents = [
            [
                'id' => 1,
                'name' => 'Ivan',
                'created_at' => '2026-05-14 12:00:00',
            ],
        ];

        $statementMock = $this->createMock(PDOStatement::class);
        $statementMock
            ->expects($this->once())
            ->method('execute')
            ->willReturn(true);
        $statementMock
            ->expects($this->once())
            ->method('fetchAll')
            ->with(PDO::FETCH_ASSOC)
            ->willReturn($expectedStudents);

        $this->pdoMock
            ->expects($this->once())
            ->method('prepare')
            ->with($this->stringContains('SELECT id, name, created_at FROM students_test'))
            ->willReturn($statementMock);

        $students = $this->student->getAll();

        $this->assertIsArray($students);
        $this->assertSame($expectedStudents, $students);
    }

    public function testAddStudentRejectsEmptyName(): void
    {
        $this->pdoMock
            ->expects($this->never())
            ->method('prepare');

        $this->expectException(InvalidArgumentException::class);
        $this->student->add('   ');
    }
}
