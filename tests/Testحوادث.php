<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class Testحوادث extends TestCase
{
    private $pdo;
    private $stmt;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->stmt = $this->createMock(PDOStatement::class);
    }

    public function testGetحوادث()
    {
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM حوادث')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'name' => 'حوادث 1'],
                ['id' => 2, 'name' => 'حوادث 2'],
            ]);

        $result = $this->getحوادث();
        $this->assertEquals([
            ['id' => 1, 'name' => 'حوادث 1'],
            ['id' => 2, 'name' => 'حوادث 2'],
        ], $result);
    }

    public function testPostحوادث()
    {
        $data = ['name' => 'حوادث 3'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO حوادث (name) VALUES (:name)')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':name', $data['name']);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $result = $this->postحوادث($data);
        $this->assertTrue($result);
    }

    public function testPutحوادث()
    {
        $id = 1;
        $data = ['name' => 'حوادث 1 updated'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE حوادث SET name = :name WHERE id = :id')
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

        $result = $this->putحوادث($id, $data);
        $this->assertTrue($result);
    }

    public function testDeleteحوادث()
    {
        $id = 1;
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM حوادث WHERE id = :id')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':id', $id);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $result = $this->deleteحوادث($id);
        $this->assertTrue($result);
    }

    private function getحوادث()
    {
        $this->pdo->query('SELECT * FROM حوادث');
        return $this->stmt->fetchAll();
    }

    private function postحوادث($data)
    {
        $stmt = $this->pdo->prepare('INSERT INTO حوادث (name) VALUES (:name)');
        $stmt->bindParam(':name', $data['name']);
        return $stmt->execute();
    }

    private function putحوادث($id, $data)
    {
        $stmt = $this->pdo->prepare('UPDATE حوادث SET name = :name WHERE id = :id');
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    private function deleteحوادث($id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM حوادث WHERE id = :id');
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}