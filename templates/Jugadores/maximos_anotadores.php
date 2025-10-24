<div class="maximosAnotadores index content">
    <h2><?= $title ?></h2>
    <p>
        <?= $this->Html->link(
    'Exportar a CSV/Excel',
    // IMPORTANTE: 'csv' debe ir dentro del array de opciones, no en la acción
    ['controller' => 'Jugadores', 'action' => 'maximosAnotadores', '_ext' => 'csv'], 
    ['class' => 'button']
        ) ?>
    </p>
    <?= $this->Html->link(
            'Exportar a PDF',
            ['controller' => 'Jugadores', 'action' => 'maximosAnotadores', '_ext' => 'pdf'],
            ['class' => 'button']
        ) ?>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Jugador</th>
                    <th>Equipo</th>
                    <th class="actions">Total Puntos</th>
                </tr>
            </thead>
            <tbody>
                <?php $posicion = 1; ?>
                <?php foreach ($anotadores as $anotador): ?>
                <tr>
                    <td>
                        <?= $posicion++ ?>. 
                        <?= $this->Html->link($anotador->nombre_completo, ['action' => 'view', $anotador->id]) ?>
                    </td>
                    <td>
                        <?= h($anotador->nombre_equipo) ?>
                    </td>
                    <td>
                        <strong><?= h($anotador->total_puntos) ?></strong>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>