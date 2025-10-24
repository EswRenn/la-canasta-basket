<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Jornada Entity
 *
 * @property int $id
 * @property string $nombre
 * @property \Cake\I18n\Date|null $fecha
 * @property \Cake\I18n\DateTime|null $creado
 * @property \Cake\I18n\DateTime|null $modificado
 *
 * @property \App\Model\Entity\Punto[] $puntos
 */
class Jornada extends Entity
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
    protected array $_accessible = [
        'nombre' => true,
        'fecha' => true,
        'creado' => true,
        'modificado' => true,
        'puntos' => true,
    ];
}
