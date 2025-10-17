<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\LivroAssuntoTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\LivroAssuntoTable Test Case
 */
class LivroAssuntoTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\LivroAssuntoTable
     */
    protected $LivroAssunto;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected $fixtures = [
        'app.LivroAssunto',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('LivroAssunto') ? [] : ['className' => LivroAssuntoTable::class];
        $this->LivroAssunto = $this->getTableLocator()->get('LivroAssunto', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->LivroAssunto);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\LivroAssuntoTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
