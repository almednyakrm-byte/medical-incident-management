<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use App\Auth;

class TestAuth extends TestCase
{
    private $auth;
    private $request;
    private $response;

    protected function setUp(): void
    {
        $this->auth = new Auth();
        $this->request = $this->createMock(ServerRequestInterface::class);
        $this->response = $this->createMock(ResponseInterface::class);
    }

    public function testLoginSuccess()
    {
        // Mock database connection
        $dbMock = $this->createMock(\PDO::class);
        $dbMock->method('prepare')
            ->willReturn($this->createMock(\PDOStatement::class));

        // Mock database query
        $stmtMock = $this->createMock(\PDOStatement::class);
        $stmtMock->method('execute')
            ->willReturn(true);
        $stmtMock->method('fetch')
            ->willReturn(['username' => 'test', 'password' => 'test']);

        $dbMock->method('prepare')
            ->willReturn($stmtMock);

        // Set up auth object with mock database connection
        $this->auth->setDatabase($dbMock);

        // Test login
        $result = $this->auth->login('test', 'test');
        $this->assertTrue($result);
    }

    public function testLoginFailure()
    {
        // Mock database connection
        $dbMock = $this->createMock(\PDO::class);
        $dbMock->method('prepare')
            ->willReturn($this->createMock(\PDOStatement::class));

        // Mock database query
        $stmtMock = $this->createMock(\PDOStatement::class);
        $stmtMock->method('execute')
            ->willReturn(true);
        $stmtMock->method('fetch')
            ->willReturn(false);

        $dbMock->method('prepare')
            ->willReturn($stmtMock);

        // Set up auth object with mock database connection
        $this->auth->setDatabase($dbMock);

        // Test login
        $result = $this->auth->login('test', 'wrong');
        $this->assertFalse($result);
    }

    public function testRegisterSuccess()
    {
        // Mock database connection
        $dbMock = $this->createMock(\PDO::class);
        $dbMock->method('prepare')
            ->willReturn($this->createMock(\PDOStatement::class));

        // Mock database query
        $stmtMock = $this->createMock(\PDOStatement::class);
        $stmtMock->method('execute')
            ->willReturn(true);

        $dbMock->method('prepare')
            ->willReturn($stmtMock);

        // Set up auth object with mock database connection
        $this->auth->setDatabase($dbMock);

        // Test register
        $result = $this->auth->register('test', 'test', 'test@example.com');
        $this->assertTrue($result);
    }

    public function testRegisterFailure()
    {
        // Mock database connection
        $dbMock = $this->createMock(\PDO::class);
        $dbMock->method('prepare')
            ->willReturn($this->createMock(\PDOStatement::class));

        // Mock database query
        $stmtMock = $this->createMock(\PDOStatement::class);
        $stmtMock->method('execute')
            ->willReturn(false);

        $dbMock->method('prepare')
            ->willReturn($stmtMock);

        // Set up auth object with mock database connection
        $this->auth->setDatabase($dbMock);

        // Test register
        $result = $this->auth->register('test', 'test', 'test@example.com');
        $this->assertFalse($result);
    }
}