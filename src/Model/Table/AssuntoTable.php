<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Assunto Model
 *
 * @property \App\Model\Table\LivroTable&\Cake\ORM\Association\BelongsToMany $Livro
 *
 * @method \App\Model\Entity\Assunto newEmptyEntity()
 * @method \App\Model\Entity\Assunto newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Assunto[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Assunto get($primaryKey, $options = [])
 * @method \App\Model\Entity\Assunto findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\Assunto patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Assunto[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Assunto|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Assunto saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Assunto[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Assunto[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\Assunto[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Assunto[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 */
class AssuntoTable extends Table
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

        $this->setTable('assunto');
        $this->setDisplayField('Descricao');
        $this->setPrimaryKey('CodAs');

        $this->belongsToMany('Livro', [
            'foreignKey' => 'Assunto_CodAs',  //assunto_id
            'targetForeignKey' => 'Livro_Codl', //livro_id
            'joinTable' => 'livro_assunto',
        ]);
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
            ->scalar('Descricao')
            ->maxLength('Descricao', 20)
            ->requirePresence('Descricao', 'create')
            ->notEmptyString('Descricao');

        return $validator;
    }
}
