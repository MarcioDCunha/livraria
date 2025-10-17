<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * LivroAssunto Entity
 *
 * @property int $Codlas
 * @property int $Livro_Codl
 * @property int $Assunto_CodAs
 */
class LivroAssunto extends Entity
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
        'Assunto_CodAs' => true,
    ];
}
