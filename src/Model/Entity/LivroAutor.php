<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * LivroAutor Entity
 *
 * @property int $Codlau
 * @property int|null $Livro_Codl
 * @property int|null $Autor_CodAu
 */
class LivroAutor extends Entity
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
        'Livro_Codl' => true,
        'Autor_CodAu' => true,
    ];
}
