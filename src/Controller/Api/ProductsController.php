<?php
declare(strict_types=1);

namespace App\Controller\Api;

use App\Controller\AppController;
use Cake\Http\Response;

class ProductsController extends AppController
{
    public function index(): Response
    {
        $products = $this->fetchTable('Products')->find()->orderByAsc('id')->all();

        return $this->json(['data' => $products]);
    }

    public function view(int $id): Response
    {
        $product = $this->fetchTable('Products')->get($id);

        return $this->json(['data' => $product]);
    }

    public function add(): Response
    {
        $products = $this->fetchTable('Products');
        $product = $products->newEntity((array)$this->request->getData());

        if (!$products->save($product)) {
            return $this->json(['errors' => $product->getErrors()], 422);
        }

        return $this->json(['data' => $product], 201);
    }

    public function edit(int $id): Response
    {
        $products = $this->fetchTable('Products');
        $product = $products->patchEntity($products->get($id), (array)$this->request->getData());

        if (!$products->save($product)) {
            return $this->json(['errors' => $product->getErrors()], 422);
        }

        return $this->json(['data' => $product]);
    }

    public function delete(int $id): Response
    {
        $products = $this->fetchTable('Products');
        $products->deleteOrFail($products->get($id));

        return $this->getResponse()->withStatus(204);
    }

    private function json(array $payload, int $status = 200): Response
    {
        return $this->getResponse()
            ->withType('application/json')
            ->withStatus($status)
            ->withStringBody((string)json_encode($payload, JSON_UNESCAPED_UNICODE));
    }
}
