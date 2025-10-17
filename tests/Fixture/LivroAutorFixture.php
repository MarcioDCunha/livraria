<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * LivroAutorFixture
 */
class LivroAutorFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public $table = 'livro_autor';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'Codlau' => 1,
                'Livro_Codl' => 1,
                'Autor_CodAu' => 1,
            ],
        ];
        parent::init();
    }
}
