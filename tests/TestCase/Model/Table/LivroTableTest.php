<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\LivroTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\LivroTable Test Case
 */
class LivroTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\LivroTable
     */
    protected $Livro;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected $fixtures = [
        'app.Livro',
        'app.Assunto',
        'app.Autor',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Livro') ? [] : ['className' => LivroTable::class];
        $this->Livro = $this->getTableLocator()->get('Livro', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Livro);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\LivroTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
