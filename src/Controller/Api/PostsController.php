<?php

declare(strict_types=1);

namespace App\Controller\Api;

use App\Controller\AppController;
use Cake\Http\Response;

/**
 * Posts Controller
 *
 * @property \App\Model\Table\PostsTable $Posts
 */

class PostsController extends AppController
{
    public function add(): Response
    {
        $post = $this->Posts->newEntity((array) $this->request->getData());

        if (!$this->Posts->save($post)) {
            return $this->json(
                ['errors' => $post->getErrors()],
                422,
            );
        }
        return $this->json(['data' => $post], 201);
    }
    public function delete(int $id): Response
    {
        $this->request->allowMethod(['delete']);

        $post = $this->Posts
            ->get($id);

        $this->Posts->deleteOrFail($post);

        return $this->getResponse()->withStatus(204);
    }


    private function json(array $payload, int $status = 200): Response
    {
        return $this->getResponse()
            ->withType('application/json')
            ->withStatus($status)
            ->withStringBody(
                (string)json_encode(
                    $payload,
                    JSON_UNESCAPED_UNICODE,
                ),
            );
    }
}
