<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\مرضىController;
use App\Repository\مرضىRepository;
use App\Entity\مرضى;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityNotFoundException;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\RouterInterface;

class Testمرضى extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;
    private $router;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(مرضىRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->controller = new مرضىController($this->repository, $this->entityManager, $this->router);
    }

    public function testGetAll()
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([]);
        $response = $this->controller->getAll();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetById()
    {
        $expectedResponse = new JsonResponse(['data' => new مرضى()]);
        $id = 1;
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(new مرضى());
        $response = $this->controller->getById($id);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetByIdNotFound()
    {
        $id = 1;
        $this->expectException(EntityNotFoundException::class);
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(null);
        $this->controller->getById($id);
    }

    public function testCreate()
    {
        $expectedResponse = new JsonResponse(['data' => new مرضى()]);
        $data = ['name' => 'مرضى'];
        $this->repository->expects($this->once())
            ->method('create')
            ->with($data)
            ->willReturn(new مرضى());
        $response = $this->controller->create($data);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdate()
    {
        $expectedResponse = new JsonResponse(['data' => new مرضى()]);
        $id = 1;
        $data = ['name' => 'مرضى'];
        $this->repository->expects($this->once())
            ->method('update')
            ->with($id, $data)
            ->willReturn(new مرضى());
        $response = $this->controller->update($id, $data);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdateNotFound()
    {
        $id = 1;
        $data = ['name' => 'مرضى'];
        $this->expectException(EntityNotFoundException::class);
        $this->repository->expects($this->once())
            ->method('update')
            ->with($id, $data)
            ->willReturn(null);
        $this->controller->update($id, $data);
    }

    public function testDelete()
    {
        $expectedResponse = new JsonResponse(['message' => 'Deleted successfully']);
        $id = 1;
        $this->repository->expects($this->once())
            ->method('delete')
            ->with($id);
        $response = $this->controller->delete($id);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDeleteNotFound()
    {
        $id = 1;
        $this->expectException(EntityNotFoundException::class);
        $this->repository->expects($this->once())
            ->method('delete')
            ->with($id)
            ->willReturn(null);
        $this->controller->delete($id);
    }
}