<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Jugadore $jugadore
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Jugadore'), ['action' => 'edit', $jugadore->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Jugadore'), ['action' => 'delete', $jugadore->id], ['confirm' => __('Are you sure you want to delete # {0}?', $jugadore->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Jugadores'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Jugadore'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="jugadores view content">
            <h3><?= h($jugadore->nombre) ?></h3>
            <table>
                <tr>
                    <th><?= __('Equipo') ?></th>
                    <td><?= $jugadore->hasValue('equipo') ? $this->Html->link($jugadore->equipo->nombre, ['controller' => 'Equipos', 'action' => 'view', $jugadore->equipo->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Nombre') ?></th>
                    <td><?= h($jugadore->nombre) ?></td>
                </tr>
                <tr>
                    <th><?= __('Apellido') ?></th>
                    <td><?= h($jugadore->apellido) ?></td>
                </tr>
                <tr>
                    <th><?= __('Foto') ?></th>
                    <td><?= h($jugadore->foto) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($jugadore->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Fecha Nacimiento') ?></th>
                    <td><?= h($jugadore->fecha_nacimiento) ?></td>
                </tr>
                <tr>
                    <th><?= __('Creado') ?></th>
                    <td><?= h($jugadore->creado) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modificado') ?></th>
                    <td><?= h($jugadore->modificado) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>