<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\PuntosTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\PuntosTable Test Case
 */
class PuntosTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\PuntosTable
     */
    protected $Puntos;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.Puntos',
        'app.Jugadors',
        'app.Jornadas',
        'app.TipoTiros',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Puntos') ? [] : ['className' => PuntosTable::class];
        $this->Puntos = $this->getTableLocator()->get('Puntos', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Puntos);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\PuntosTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\PuntosTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
