<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Livro Model
 *
 * @property \App\Model\Table\AssuntoTable&\Cake\ORM\Association\BelongsToMany $Assunto
 * @property \App\Model\Table\AutorTable&\Cake\ORM\Association\BelongsToMany $Autor
 *
 * @method \App\Model\Entity\Livro newEmptyEntity()
 * @method \App\Model\Entity\Livro newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Livro[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Livro get($primaryKey, $options = [])
 * @method \App\Model\Entity\Livro findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\Livro patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Livro[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Livro|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Livro saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Livro[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Livro[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\Livro[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Livro[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 */
class LivroTable extends Table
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

        $this->setTable('livro');
        $this->setDisplayField('Titulo');
        $this->setPrimaryKey('Codl');

        $this->belongsToMany('Assunto', [
            'foreignKey' => 'Livro_Codl',
            'targetForeignKey' => 'Assunto_CodAs',  //assunto_id
            'joinTable' => 'livro_assunto',
        ]);
        $this->belongsToMany('Autor', [
            'foreignKey' => 'Livro_Codl', // livro_id
            'targetForeignKey' => 'Autor_CodAu',  //autor_id
            'joinTable' => 'livro_autor',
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
            ->scalar('Titulo')
            ->maxLength('Titulo', 40)
            ->requirePresence('Titulo', 'create')
            ->notEmptyString('Titulo');

        $validator
            ->scalar('Editora')
            ->maxLength('Editora', 40)
            ->requirePresence('Editora', 'create')
            ->notEmptyString('Editora');

        $validator
            ->integer('Edicao')
            ->requirePresence('Edicao', 'create')
            ->notEmptyString('Edicao');

        $validator
            ->scalar('AnoPublicacao')
            ->maxLength('AnoPublicacao', 4)
            ->requirePresence('AnoPublicacao', 'create')
            ->notEmptyString('AnoPublicacao');

        $validator
            ->decimal('Preco')
            ->requirePresence('Preco', 'create')
            ->notEmptyString('Preco');

        return $validator;
    }
}
