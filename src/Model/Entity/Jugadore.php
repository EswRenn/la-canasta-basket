<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Jugadore Entity
 *
 * @property int $id
 * @property int $equipo_id
 * @property string $nombre
 * @property string $apellido
 * @property \Cake\I18n\Date $fecha_nacimiento
 * @property string|null $foto
 * @property \Cake\I18n\DateTime|null $creado
 * @property \Cake\I18n\DateTime|null $modificado
 *
 * @property \App\Model\Entity\Equipo $equipo
 */
class Jugadore extends Entity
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
        'equipo_id' => true,
        'nombre' => true,
        'apellido' => true,
        'fecha_nacimiento' => true,
        'foto' => true,
        'creado' => true,
        'modificado' => true,
        'equipo' => true,
    ];
}
