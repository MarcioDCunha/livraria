<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\LivroAutorTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\LivroAutorTable Test Case
 */
class LivroAutorTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\LivroAutorTable
     */
    protected $LivroAutor;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected $fixtures = [
        'app.LivroAutor',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('LivroAutor') ? [] : ['className' => LivroAutorTable::class];
        $this->LivroAutor = $this->getTableLocator()->get('LivroAutor', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->LivroAutor);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\LivroAutorTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
