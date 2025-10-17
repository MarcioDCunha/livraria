<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Livro Entity
 *
 * @property int $Codl
 * @property string $Titulo
 * @property string $Editora
 * @property int $Edicao
 * @property string $AnoPublicacao
 * @property string $Preco
 *
 * @property \App\Model\Entity\Assunto[] $assunto
 * @property \App\Model\Entity\Autor[] $autor
 */
class Livro extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected $_accessible = [
        'Titulo' => true,
        'Editora' => true,
        'Edicao' => true,
        'AnoPublicacao' => true,
        'Preco' => true,
        'assunto' => true,
        'autor' => true,
    ];
}
