<?php
declare(strict_types=1);

namespace App\Controller\Api;

use App\Controller\AppController;
use Cake\Http\Response;

class UsersController extends AppController
{
    public function index(): Response
    {
        $users = $this->fetchTable('Users')
            ->find()
            ->contain(['Posts'])
            ->orderByAsc('Users.id')
            ->all();

        return $this->json(['data' => $users]);
    }

    public function view(int $id): Response
    {
        $user = $this->fetchTable('Users')->get($id, contain: ['Posts']);

        return $this->json(['data' => $user]);
    }

    public function add(): Response
    {
        $users = $this->fetchTable('Users');
        $user = $users->newEntity((array)$this->request->getData());

        if (!$users->save($user)) {
            return $this->json(['errors' => $user->getErrors()], 422);
        }

        return $this->json(['data' => $user], 201);
    }

    public function edit(int $id): Response
    {
        $users = $this->fetchTable('Users');
        $user = $users->patchEntity(
            $users->get($id),
            (array)$this->request->getData(),
        );

        if (!$users->save($user)) {
            return $this->json(['errors' => $user->getErrors()], 422);
        }

        return $this->json(['data' => $user]);
    }

    public function delete(int $id): Response
    {
        $users = $this->fetchTable('Users');
        $users->deleteOrFail($users->get($id));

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
