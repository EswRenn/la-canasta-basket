<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Equipo $equipo
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Equipo'), ['action' => 'edit', $equipo->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Equipo'), ['action' => 'delete', $equipo->id], ['confirm' => __('Are you sure you want to delete # {0}?', $equipo->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Equipos'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Equipo'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="equipos view content">
            <h3><?= h($equipo->nombre) ?></h3>
            <table>
                <tr>
                    <th><?= __('Nombre') ?></th>
                    <td><?= h($equipo->nombre) ?></td>
                </tr>
                <tr>
                    <th><?= __('Logo') ?></th>
                    <td>
                        <?php if (!empty($equipo->logo)): ?>
                            <?php 
                                // Lógica robusta para el Logo del equipo
                                $logoPath = str_replace(['webroot/img/', 'img/'], '', $equipo->logo);
                                $displayLogoPath = (strpos($logoPath, 'logos/') === 0) ? $logoPath : 'logos/' . $logoPath;
                            ?>
                            <?= $this->Html->image($displayLogoPath, [
                                'alt' => 'Logo de ' . $equipo->nombre,
                                'style' => 'max-width: 80px; height: auto; border: 1px solid #ccc; padding: 5px; border-radius: 5px;'
                            ]) ?>
                        <?php else: ?>
                            <?= __('No hay logo') ?>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($equipo->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Creado') ?></th>
                    <td><?= h($equipo->creado) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modificado') ?></th>
                    <td><?= h($equipo->modificado) ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Related Jugadores') ?></h4>
                <?php if (!empty($equipo->jugadores)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Equipo Id') ?></th>
                            <th><?= __('Nombre') ?></th>
                            <th><?= __('Apellido') ?></th>
                            <th><?= __('Fecha Nacimiento') ?></th>
                            <th><?= __('Foto') ?></th>
                            <th><?= __('Creado') ?></th>
                            <th><?= __('Modificado') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($equipo->jugadores as $jugadore) : ?>
                        <tr>
                            <td><?= h($jugadore->id) ?></td>
                            <td><?= h($jugadore->equipo_id) ?></td>
                            <td><?= h($jugadore->nombre) ?></td>
                            <td><?= h($jugadore->apellido) ?></td>
                            <td><?= h($jugadore->fecha_nacimiento) ?></td>
                            <td>
                                <?php if (!empty($jugadore->foto)): ?>
                                    <?php
                                        // SOLUCIÓN CLAVE para la foto del jugador:
                                        // 1. Quitamos cualquier prefijo de ruta que se haya guardado (ej. 'webroot/img/', 'img/').
                                        $fotoPath = str_replace(['webroot/img/', 'img/'], '', $jugadore->foto);
                                        
                                        // 2. Si la ruta ya empieza con 'jugadores/', la usamos tal cual.
                                        //    Si no, le anteponemos 'jugadores/'.
                                        $displayFotoPath = (strpos($fotoPath, 'jugadores/') === 0) ? $fotoPath : 'jugadores/' . $fotoPath;
                                    ?>
                                    <?= $this->Html->image($displayFotoPath, [
                                        'alt' => 'Foto de ' . $jugadore->nombre . ' ' . $jugadore->apellido,
                                        'style' => 'max-width: 50px; height: auto; border-radius: 50%; object-fit: cover; border: 1px solid #eee;' // Estilo para una foto de perfil redonda
                                    ]) ?>
                                <?php else: ?>
                                    <?= __('Sin Foto') ?>
                                <?php endif; ?>
                            </td>
                            <td><?= h($jugadore->creado) ?></td>
                            <td><?= h($jugadore->modificado) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Jugadores', 'action' => 'view', $jugadore->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Jugadores', 'action' => 'edit', $jugadore->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'Jugadores', 'action' => 'delete', $jugadore->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $jugadore->nombre), // Mejor confirmación
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>