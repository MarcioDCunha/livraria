<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * LivroAssunto Model
 *
 * @method \App\Model\Entity\LivroAssunto newEmptyEntity()
 * @method \App\Model\Entity\LivroAssunto newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\LivroAssunto[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\LivroAssunto get($primaryKey, $options = [])
 * @method \App\Model\Entity\LivroAssunto findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\LivroAssunto patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\LivroAssunto[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\LivroAssunto|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\LivroAssunto saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\LivroAssunto[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\LivroAssunto[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\LivroAssunto[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\LivroAssunto[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 */
class LivroAssuntoTable extends Table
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

        $this->setTable('livro_assunto');
        $this->setDisplayField('Codlas');
        $this->setPrimaryKey('Codlas');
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
            ->requirePresence('Livro_Codl', 'create')
            ->notEmptyString('Livro_Codl');

        $validator
            ->integer('Assunto_CodAs')
            ->requirePresence('Assunto_CodAs', 'create')
            ->notEmptyString('Assunto_CodAs');

        return $validator;
    }
}
