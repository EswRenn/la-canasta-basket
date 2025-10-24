<div class="listaPorEquipo index content">
    <h2><?= $title ?></h2>
    
    <?php if (!empty($equipo->logo)): ?>
        <?= $this->Html->image($equipo->logo, ['style' => 'max-width: 100px; max-height: 100px; margin-bottom: 20px;']) ?>
    <?php else: ?>
        <p>No hay logo registrado para este equipo.</p>
    <?php endif; ?>
    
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
                <?php foreach ($jugadores as $jugador): ?>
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
</div>