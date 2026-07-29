<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class Testإجراءات extends TestCase
{
    private $pdo;
    private $stmt;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->stmt = $this->createMock(PDOStatement::class);
    }

    public function testGetإجراءات()
    {
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM إجراءات')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'name' => 'إجراء 1'],
                ['id' => 2, 'name' => 'إجراء 2'],
            ]);

        $إجراءات = new إجراءات($this->pdo);
        $result = $إجراءات->getإجراءات();

        $this->assertIsArray($result);
        $this->assertCount(2, $result);
    }

    public function testPostإجراءات()
    {
        $data = ['name' => 'إجراء 3'];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO إجراءات (name) VALUES (:name)')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':name', $data['name']);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $إجراءات = new إجراءات($this->pdo);
        $result = $إجراءات->postإجراءات($data);

        $this->assertTrue($result);
    }

    public function testPutإجراءات()
    {
        $id = 1;
        $data = ['name' => 'إجراء 1 updated'];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE إجراءات SET name = :name WHERE id = :id')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':name', $data['name']);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':id', $id);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $إجراءات = new إجراءات($this->pdo);
        $result = $إجراءات->putإجراءات($id, $data);

        $this->assertTrue($result);
    }

    public function testDeleteإجراءات()
    {
        $id = 1;

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM إجراءات WHERE id = :id')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':id', $id);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $إجراءات = new إجراءات($this->pdo);
        $result = $إجراءات->deleteإجراءات($id);

        $this->assertTrue($result);
    }
}

class إجراءات
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getإجراءات()
    {
        $stmt = $this->pdo->query('SELECT * FROM إجراءات');
        return $stmt->fetchAll();
    }

    public function postإجراءات(array $data)
    {
        $stmt = $this->pdo->prepare('INSERT INTO إجراءات (name) VALUES (:name)');
        $stmt->bindParam(':name', $data['name']);
        return $stmt->execute();
    }

    public function putإجراءات(int $id, array $data)
    {
        $stmt = $this->pdo->prepare('UPDATE إجراءات SET name = :name WHERE id = :id');
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function deleteإجراءات(int $id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM إجراءات WHERE id = :id');
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}