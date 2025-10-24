<div class="listaGeneral index content">
    <h2><?= $title ?></h2>
    
    <?php foreach ($jugadoresAgrupados as $nombreEquipo => $jugadoresDeEquipo): ?>
        
        <h3 class="mt-4"><?= h($nombreEquipo) ?></h3>
        
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Fecha Nacimiento</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($jugadoresDeEquipo as $jugador): ?>
                        <tr>
                            <td>
                                <?= $this->Html->image($jugador->foto, ['style' => 'max-width: 50px; max-height: 50px;']) ?>
                            </td>
                            <td><?= h($jugador->nombre) ?></td>
                            <td><?= h($jugador->apellido) ?></td>
                            <td><?= h($jugador->fecha_nacimiento) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <hr/>
        
    <?php endforeach; ?>
</div>