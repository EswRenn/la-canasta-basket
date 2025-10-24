<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\TiposTiroTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\TiposTiroTable Test Case
 */
class TiposTiroTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\TiposTiroTable
     */
    protected $TiposTiro;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.TiposTiro',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('TiposTiro') ? [] : ['className' => TiposTiroTable::class];
        $this->TiposTiro = $this->getTableLocator()->get('TiposTiro', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->TiposTiro);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\TiposTiroTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
