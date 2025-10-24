<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Jugadores Model
 *
 * @property \App\Model\Table\EquiposTable&\Cake\ORM\Association\BelongsTo $Equipos
 *
 * @method \App\Model\Entity\Jugadore newEmptyEntity()
 * @method \App\Model\Entity\Jugadore newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Jugadore> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Jugadore get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Jugadore findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Jugadore patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Jugadore> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Jugadore|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Jugadore saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Jugadore>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Jugadore>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Jugadore>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Jugadore> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Jugadore>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Jugadore>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Jugadore>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Jugadore> deleteManyOrFail(iterable $entities, array $options = [])
 */
class JugadoresTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('jugadores');
        $this->setDisplayField('nombre');
        $this->setPrimaryKey('id');

        $this->belongsTo('Equipos', [
            'foreignKey' => 'equipo_id',
            'joinType' => 'INNER',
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
            ->integer('equipo_id')
            ->notEmptyString('equipo_id');

        $validator
            ->scalar('nombre')
            ->maxLength('nombre', 50)
            ->requirePresence('nombre', 'create')
            ->notEmptyString('nombre');

        $validator
            ->scalar('apellido')
            ->maxLength('apellido', 50)
            ->requirePresence('apellido', 'create')
            ->notEmptyString('apellido');

        $validator
            ->date('fecha_nacimiento')
            ->requirePresence('fecha_nacimiento', 'create')
            ->notEmptyDate('fecha_nacimiento');

        $validator
            ->scalar('foto')
            ->maxLength('foto', 255)
            ->allowEmptyString('foto');

        $validator
            ->dateTime('creado')
            ->allowEmptyDateTime('creado');

        $validator
            ->dateTime('modificado')
            ->allowEmptyDateTime('modificado');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['equipo_id'], 'Equipos'), ['errorField' => 'equipo_id']);

        return $rules;
    }
}
