<?php

declare(strict_types=1);

namespace App\Tests;

use App\بضائع\Controller\بضائعController;
use App\بضائع\Repository\بضائعRepository;
use PHPUnit\Framework\TestCase;
use Prophecy\Prophecy\ObjectProphecy;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;

class Testبضائع extends TestCase
{
    private بضائعController $controller;
    private ObjectProphecy $repository;
    private ServerRequestInterface $request;
    private ResponseInterface $response;

    protected function setUp(): void
    {
        $this->repository = $this->prophesize(بضائعRepository::class);
        $this->controller = new بضائعController($this->repository->reveal());
        $this->request = $this->createMock(ServerRequestInterface::class);
        $this->response = $this->createMock(ResponseInterface::class);
    }

    public function testGetAllبضائع(): void
    {
        $this->repository->getAllبضائع()->willReturn([
            ['id' => 1, 'name' => 'بضائع 1'],
            ['id' => 2, 'name' => 'بضائع 2'],
        ]);

        $response = $this->controller->getAllبضائع($this->request, $this->response);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals([
            ['id' => 1, 'name' => 'بضائع 1'],
            ['id' => 2, 'name' => 'بضائع 2'],
        ], json_decode($response->getBody()->getContents(), true));
    }

    public function testGetبضائعById(): void
    {
        $this->repository->getبضائعById(1)->willReturn(['id' => 1, 'name' => 'بضائع 1']);

        $this->request->method('getAttribute')->willReturn(1);

        $response = $this->controller->getبضائعById($this->request, $this->response);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'بضائع 1'], json_decode($response->getBody()->getContents(), true));
    }

    public function testCreateبضائع(): void
    {
        $this->repository->createبضائع(['name' => 'بضائع 3'])->willReturn(['id' => 3, 'name' => 'بضائع 3']);

        $this->request->method('getParsedBody')->willReturn(['name' => 'بضائع 3']);

        $response = $this->controller->createبضائع($this->request, $this->response);

        $this->assertEquals(201, $response->getStatusCode());
        $this->assertEquals(['id' => 3, 'name' => 'بضائع 3'], json_decode($response->getBody()->getContents(), true));
    }

    public function testUpdateبضائع(): void
    {
        $this->repository->updateبضائع(1, ['name' => 'بضائع 1 updated'])->willReturn(['id' => 1, 'name' => 'بضائع 1 updated']);

        $this->request->method('getAttribute')->willReturn(1);
        $this->request->method('getParsedBody')->willReturn(['name' => 'بضائع 1 updated']);

        $response = $this->controller->updateبضائع($this->request, $this->response);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'بضائع 1 updated'], json_decode($response->getBody()->getContents(), true));
    }

    public function testDeleteبضائع(): void
    {
        $this->repository->deleteبضائع(1)->willReturn(true);

        $this->request->method('getAttribute')->willReturn(1);

        $response = $this->controller->deleteبضائع($this->request, $this->response);

        $this->assertEquals(204, $response->getStatusCode());
    }
}