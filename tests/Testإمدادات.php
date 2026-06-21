<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\إمداداتController;
use App\Repository\إمداداتRepository;
use App\Entity\إمدادات;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class Testإمدادات extends TestCase
{
    private $controller;
    private $repository;
    private $request;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(إمداداتRepository::class);
        $this->controller = new إمداداتController($this->repository);
        $this->request = new Request();
    }

    public function testGetAll(): void
    {
        $expectedResponse = ['data' => []];
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($expectedResponse['data']);

        $response = $this->controller->getAll($this->request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($expectedResponse), $response->getContent());
    }

    public function testGetOne(): void
    {
        $expectedResponse = ['data' => new إمدادات()];
        $id = 1;
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn($expectedResponse['data']);

        $this->request->query->set('id', $id);
        $response = $this->controller->getOne($this->request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($expectedResponse), $response->getContent());
    }

    public function testGetOneNotFound(): void
    {
        $id = 1;
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(null);

        $this->request->query->set('id', $id);
        $this->expectException(NotFoundHttpException::class);
        $this->controller->getOne($this->request);
    }

    public function testCreate(): void
    {
        $expectedResponse = ['data' => new إمدادات()];
        $data = ['name' => 'إمدادات'];
        $this->repository->expects($this->once())
            ->method('create')
            ->with($data)
            ->willReturn($expectedResponse['data']);

        $this->request->request->replace($data);
        $response = $this->controller->create($this->request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals(json_encode($expectedResponse), $response->getContent());
    }

    public function testUpdate(): void
    {
        $expectedResponse = ['data' => new إمدادات()];
        $id = 1;
        $data = ['name' => 'إمدادات'];
        $this->repository->expects($this->once())
            ->method('update')
            ->with($id, $data)
            ->willReturn($expectedResponse['data']);

        $this->request->request->replace($data);
        $this->request->query->set('id', $id);
        $response = $this->controller->update($this->request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($expectedResponse), $response->getContent());
    }

    public function testUpdateNotFound(): void
    {
        $id = 1;
        $data = ['name' => 'إمدادات'];
        $this->repository->expects($this->once())
            ->method('update')
            ->with($id, $data)
            ->willReturn(null);

        $this->request->request->replace($data);
        $this->request->query->set('id', $id);
        $this->expectException(NotFoundHttpException::class);
        $this->controller->update($this->request);
    }

    public function testDelete(): void
    {
        $id = 1;
        $this->repository->expects($this->once())
            ->method('delete')
            ->with($id);

        $this->request->query->set('id', $id);
        $response = $this->controller->delete($this->request);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}