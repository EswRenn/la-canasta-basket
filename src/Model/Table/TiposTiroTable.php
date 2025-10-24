<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * TiposTiro Model
 *
 * @method \App\Model\Entity\TiposTiro newEmptyEntity()
 * @method \App\Model\Entity\TiposTiro newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\TiposTiro> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\TiposTiro get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\TiposTiro findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\TiposTiro patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\TiposTiro> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\TiposTiro|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\TiposTiro saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\TiposTiro>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\TiposTiro>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\TiposTiro>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\TiposTiro> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\TiposTiro>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\TiposTiro>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\TiposTiro>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\TiposTiro> deleteManyOrFail(iterable $entities, array $options = [])
 */
class TiposTiroTable extends Table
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

        $this->setTable('tipos_tiro');
        $this->setDisplayField('nombre');
        $this->setPrimaryKey('id');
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
            ->scalar('nombre')
            ->maxLength('nombre', 50)
            ->requirePresence('nombre', 'create')
            ->notEmptyString('nombre');

        return $validator;
    }
}
