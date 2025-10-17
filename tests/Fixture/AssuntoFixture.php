<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * AssuntoFixture
 */
class AssuntoFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public $table = 'assunto';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'CodAs' => 1,
                'Descricao' => 'Lorem ipsum dolor ',
            ],
        ];
        parent::init();
    }
}
