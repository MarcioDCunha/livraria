<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\AssuntoTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\AssuntoTable Test Case
 */
class AssuntoTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\AssuntoTable
     */
    protected $Assunto;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected $fixtures = [
        'app.Assunto',
        'app.Livro',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Assunto') ? [] : ['className' => AssuntoTable::class];
        $this->Assunto = $this->getTableLocator()->get('Assunto', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Assunto);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\AssuntoTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
