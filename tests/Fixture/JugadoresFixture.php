<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * JugadoresFixture
 */
class JugadoresFixture extends TestFixture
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
                'equipo_id' => 1,
                'nombre' => 'Lorem ipsum dolor sit amet',
                'apellido' => 'Lorem ipsum dolor sit amet',
                'fecha_nacimiento' => '2025-10-08',
                'foto' => 'Lorem ipsum dolor sit amet',
                'creado' => '2025-10-08 02:31:30',
                'modificado' => '2025-10-08 02:31:30',
            ],
        ];
        parent::init();
    }
}
