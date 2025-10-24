<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * JornadasFixture
 */
class JornadasFixture extends TestFixture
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
                'nombre' => 'Lorem ipsum dolor sit amet',
                'fecha' => '2025-10-08',
                'creado' => '2025-10-08 02:31:25',
                'modificado' => '2025-10-08 02:31:25',
            ],
        ];
        parent::init();
    }
}
