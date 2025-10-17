<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * LivroFixture
 */
class LivroFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public $table = 'livro';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'Codl' => 1,
                'Titulo' => 'Lorem ipsum dolor sit amet',
                'Editora' => 'Lorem ipsum dolor sit amet',
                'Edicao' => 1,
                'AnoPublicacao' => 'Lo',
                'Preco' => 1.5,
            ],
        ];
        parent::init();
    }
}
