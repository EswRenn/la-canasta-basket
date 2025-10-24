<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Punto Entity
 *
 * @property int $id
 * @property int $jugador_id
 * @property int $jornada_id
 * @property int $tipo_tiro_id
 * @property int $cantidad_puntos
 * @property \Cake\I18n\DateTime|null $creado
 * @property \Cake\I18n\DateTime|null $modificado
 *
 * @property \App\Model\Entity\Jugadore $jugador
 * @property \App\Model\Entity\Jornada $jornada
 * @property \App\Model\Entity\TipoTiro $tipo_tiro
 */
class Punto extends Entity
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
        'jugador_id' => true,
        'jornada_id' => true,
        'tipo_tiro_id' => true,
        'cantidad_puntos' => true,
        'creado' => true,
        'modificado' => true,
        'jugador' => true,
        'jornada' => true,
        'tipo_tiro' => true,
    ];
}
