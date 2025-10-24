<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Equipo Entity
 *
 * @property int $id
 * @property string $nombre
 * @property string|null $logo
 * @property \Cake\I18n\DateTime|null $creado
 * @property \Cake\I18n\DateTime|null $modificado
 *
 * @property \App\Model\Entity\Jugadore[] $jugadores
 */
class Equipo extends Entity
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
        'logo' => true,
        'creado' => true,
        'modificado' => true,
        'jugadores' => true,
    ];
}
