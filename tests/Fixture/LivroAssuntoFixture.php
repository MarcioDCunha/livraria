<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * LivroAssuntoFixture
 */
class LivroAssuntoFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public $table = 'livro_assunto';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'Codlas' => 1,
                'Livro_Codl' => 1,
                'Assunto_CodAs' => 1,
            ],
        ];
        parent::init();
    }
}
