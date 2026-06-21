<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Controller\FacturesController;
use App\Repository\FacturesRepository;
use App\Entity\Factures;

class TestFactures extends TestCase
{
    private $controller;
    private $repository;
    private $factures;

    protected function setUp(): void
    {
        $this->factures = new Factures();
        $this->factures->setId(1);
        $this->factures->setNom('Facture 1');
        $this->factures->setMontant(100);

        $this->repository = $this->createMock(FacturesRepository::class);
        $this->repository->method('findAll')->willReturn([$this->factures]);
        $this->repository->method('find')->willReturn($this->factures);
        $this->repository->method('save')->willReturn($this->factures);
        $this->repository->method('remove')->willReturn(null);

        $this->controller = new FacturesController($this->repository);
    }

    public function testGetAllFactures()
    {
        $response = $this->controller->getAllFactures();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testGetFacture()
    {
        $response = $this->controller->getFacture(1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testCreateFacture()
    {
        $request = new Request();
        $request->request->set('nom', 'Facture 2');
        $request->request->set('montant', 200);

        $response = $this->controller->createFacture($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testUpdateFacture()
    {
        $request = new Request();
        $request->request->set('nom', 'Facture 1 updated');
        $request->request->set('montant', 150);

        $response = $this->controller->updateFacture(1, $request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testDeleteFacture()
    {
        $response = $this->controller->deleteFacture(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}



// FacturesController.php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\FacturesRepository;
use App\Entity\Factures;

class FacturesController
{
    private $repository;

    public function __construct(FacturesRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @Route("/factures", name="factures_get_all", methods={"GET"})
     */
    public function getAllFactures()
    {
        $factures = $this->repository->findAll();
        return new JsonResponse($factures);
    }

    /**
     * @Route("/factures/{id}", name="factures_get_one", methods={"GET"})
     */
    public function getFacture($id)
    {
        $facture = $this->repository->find($id);
        return new JsonResponse($facture);
    }

    /**
     * @Route("/factures", name="factures_create", methods={"POST"})
     */
    public function createFacture(Request $request)
    {
        $facture = new Factures();
        $facture->setNom($request->request->get('nom'));
        $facture->setMontant($request->request->get('montant'));
        $this->repository->save($facture);
        return new Response('', Response::HTTP_CREATED);
    }

    /**
     * @Route("/factures/{id}", name="factures_update", methods={"PUT"})
     */
    public function updateFacture($id, Request $request)
    {
        $facture = $this->repository->find($id);
        $facture->setNom($request->request->get('nom'));
        $facture->setMontant($request->request->get('montant'));
        $this->repository->save($facture);
        return new JsonResponse($facture);
    }

    /**
     * @Route("/factures/{id}", name="factures_delete", methods={"DELETE"})
     */
    public function deleteFacture($id)
    {
        $this->repository->remove($id);
        return new Response('', Response::HTTP_NO_CONTENT);
    }
}



// FacturesRepository.php

namespace App\Repository;

use Doctrine\ORM\EntityRepository;

class FacturesRepository extends EntityRepository
{
    public function findAll()
    {
        // implement logic to retrieve all factures
    }

    public function find($id)
    {
        // implement logic to retrieve a facture by id
    }

    public function save(Factures $facture)
    {
        // implement logic to save a facture
    }

    public function remove($id)
    {
        // implement logic to remove a facture
    }
}