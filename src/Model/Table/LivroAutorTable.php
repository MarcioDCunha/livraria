<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * LivroAutor Model
 *
 * @method \App\Model\Entity\LivroAutor newEmptyEntity()
 * @method \App\Model\Entity\LivroAutor newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\LivroAutor[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\LivroAutor get($primaryKey, $options = [])
 * @method \App\Model\Entity\LivroAutor findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\LivroAutor patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\LivroAutor[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\LivroAutor|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\LivroAutor saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\LivroAutor[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\LivroAutor[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\LivroAutor[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\LivroAutor[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 */
class LivroAutorTable extends Table
{
    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('livro_autor');
        $this->setDisplayField('Codlau');
        $this->setPrimaryKey('Codlau');
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('Livro_Codl')
            ->allowEmptyString('Livro_Codl');

        $validator
            ->integer('Autor_CodAu')
            ->allowEmptyString('Autor_CodAu');

        return $validator;
    }
}
