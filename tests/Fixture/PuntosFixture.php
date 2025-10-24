<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * PuntosFixture
 */
class PuntosFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'jugador_id' => 1,
                'jornada_id' => 1,
                'tipo_tiro_id' => 1,
                'cantidad_puntos' => 1,
                'creado' => '2025-10-08 02:31:38',
                'modificado' => '2025-10-08 02:31:38',
            ],
        ];
        parent::init();
    }
}
