<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\StoreController;
use App\Repository\StoreRepository;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class Testمستودعات extends TestCase
{
    private $storeController;
    private $storeRepository;
    private $pdo;

    protected function setUp(): void
    {
        $this->storeRepository = $this->createMock(StoreRepository::class);
        $this->pdo = $this->createMock(\PDO::class);
        $this->storeController = new StoreController($this->storeRepository);
    }

    public function testGetAllStores()
    {
        $expectedResponse = ['stores' => []];
        $this->storeRepository->expects($this->once())
            ->method('getAllStores')
            ->willReturn($expectedResponse);
        $response = $this->storeController->getAllStores();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreateStore()
    {
        $storeData = ['name' => 'Test Store'];
        $expectedResponse = ['message' => 'Store created successfully'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with($storeData);
        $this->storeRepository->expects($this->once())
            ->method('createStore')
            ->with($storeData);
        $response = $this->storeController->createStore($storeData);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdateStore()
    {
        $storeId = 1;
        $storeData = ['name' => 'Updated Store'];
        $expectedResponse = ['message' => 'Store updated successfully'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with($storeData);
        $this->storeRepository->expects($this->once())
            ->method('updateStore')
            ->with($storeId, $storeData);
        $response = $this->storeController->updateStore($storeId, $storeData);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDeleteStore()
    {
        $storeId = 1;
        $expectedResponse = ['message' => 'Store deleted successfully'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['id' => $storeId]);
        $this->storeRepository->expects($this->once())
            ->method('deleteStore')
            ->with($storeId);
        $response = $this->storeController->deleteStore($storeId);
        $this->assertEquals($expectedResponse, $response);
    }
}



// StoreController.php
namespace App\Controller;

use App\Repository\StoreRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class StoreController
{
    private $storeRepository;

    public function __construct(StoreRepository $storeRepository)
    {
        $this->storeRepository = $storeRepository;
    }

    public function getAllStores()
    {
        return $this->storeRepository->getAllStores();
    }

    public function createStore(array $storeData)
    {
        $this->pdo->prepare('INSERT INTO stores (name) VALUES (:name)')->execute($storeData);
        return ['message' => 'Store created successfully'];
    }

    public function updateStore(int $storeId, array $storeData)
    {
        $this->pdo->prepare('UPDATE stores SET name = :name WHERE id = :id')->execute($storeData);
        return ['message' => 'Store updated successfully'];
    }

    public function deleteStore(int $storeId)
    {
        $this->pdo->prepare('DELETE FROM stores WHERE id = :id')->execute(['id' => $storeId]);
        return ['message' => 'Store deleted successfully'];
    }
}