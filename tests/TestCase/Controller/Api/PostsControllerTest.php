<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller\Api;

use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

/**
 * App\Controller\Api\PostsController Test Case
 *
 * @link \App\Controller\Api\PostsController
 */
class PostsControllerTest extends TestCase
{
    use IntegrationTestTrait;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.Posts',
        'app.Users',
    ];

    public function testAddCreatesPost(): void
    {
        $this->post('/api/posts', [
            'user_id' => 1,
            'title' => 'Aprendendo Git Flow',
            'body' => 'Post criado durante os estudos de testes automatizados.',
            'published' => true,
        ]);

        $this->assertResponseCode(201);
        $this->assertContentType('application/json');
        $this->assertResponseContains('Aprendendo Git Flow');

        $posts = $this->getTableLocator()->get('Posts');
        $this->assertTrue($posts->exists(['title' => 'Aprendendo Git Flow']));
    }

    public function testDeleteRemovesPost(): void
    {
        $this->delete('/api/posts/1');

        $this->assertResponseCode(204);

        $posts = $this->getTableLocator()->get('Posts');
        $this->assertFalse($posts->exists(['id' => 1]));
    }
}
