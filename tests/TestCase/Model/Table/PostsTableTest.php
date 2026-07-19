<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\PostsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\PostsTable Test Case
 */
class PostsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\PostsTable
     */
    protected $Posts;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.Posts',
        'app.Users',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Posts') ? [] : ['className' => PostsTable::class];
        $this->Posts = $this->getTableLocator()->get('Posts', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Posts);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\PostsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $validPost = $this->Posts->newEntity([
            'user_id' => 1,
            'title' => 'Um post válido',
            'body' => 'Conteúdo do post.',
            'published' => true,
        ]);
        $this->assertEmpty($validPost->getErrors());

        $invalidPost = $this->Posts->newEntity([
            'user_id' => null,
            'title' => '',
            'body' => '',
        ]);
        $errors = $invalidPost->getErrors();

        $this->assertArrayHasKey('user_id', $errors);
        $this->assertArrayHasKey('title', $errors);
        $this->assertArrayHasKey('body', $errors);
        $this->assertArrayHasKey('published', $errors);
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\PostsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $post = $this->Posts->newEntity([
            'user_id' => 999,
            'title' => 'Usuário inexistente',
            'body' => 'Este post não deve ser salvo.',
            'published' => false,
        ]);

        $this->assertFalse($this->Posts->save($post));
        $this->assertArrayHasKey('user_id', $post->getErrors());
    }
}
