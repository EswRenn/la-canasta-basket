<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Puntos Model
 *
 * @property \App\Model\Table\JugadoresTable&\Cake\ORM\Association\BelongsTo $Jugadors
 * @property \App\Model\Table\JornadasTable&\Cake\ORM\Association\BelongsTo $Jornadas
 * @property \App\Model\Table\TiposTiroTable&\Cake\ORM\Association\BelongsTo $TipoTiros
 *
 * @method \App\Model\Entity\Punto newEmptyEntity()
 * @method \App\Model\Entity\Punto newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Punto> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Punto get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Punto findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Punto patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Punto> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Punto|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Punto saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Punto>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Punto>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Punto>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Punto> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Punto>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Punto>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Punto>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Punto> deleteManyOrFail(iterable $entities, array $options = [])
 */
class PuntosTable extends Table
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

        $this->setTable('puntos');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('Jugadors', [
            'foreignKey' => 'jugador_id',
            'className' => 'Jugadores',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Jornadas', [
            'foreignKey' => 'jornada_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('TipoTiros', [
            'foreignKey' => 'tipo_tiro_id',
            'className' => 'TiposTiro',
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
            ->integer('jugador_id')
            ->notEmptyString('jugador_id');

        $validator
            ->integer('jornada_id')
            ->notEmptyString('jornada_id');

        $validator
            ->integer('tipo_tiro_id')
            ->notEmptyString('tipo_tiro_id');

        $validator
            ->integer('cantidad_puntos')
            ->requirePresence('cantidad_puntos', 'create')
            ->notEmptyString('cantidad_puntos');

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
        $rules->add($rules->existsIn(['jugador_id'], 'Jugadors'), ['errorField' => 'jugador_id']);
        $rules->add($rules->existsIn(['jornada_id'], 'Jornadas'), ['errorField' => 'jornada_id']);
        $rules->add($rules->existsIn(['tipo_tiro_id'], 'TipoTiros'), ['errorField' => 'tipo_tiro_id']);

        return $rules;
    }
}
