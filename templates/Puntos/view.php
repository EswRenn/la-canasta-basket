<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Punto $punto
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Punto'), ['action' => 'edit', $punto->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Punto'), ['action' => 'delete', $punto->id], ['confirm' => __('Are you sure you want to delete # {0}?', $punto->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Puntos'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Punto'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="puntos view content">
            <h3><?= h($punto->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Jugador') ?></th>
                    <td><?= $punto->hasValue('jugador') ? $this->Html->link($punto->jugador->nombre, ['controller' => 'Jugadores', 'action' => 'view', $punto->jugador->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Jornada') ?></th>
                    <td><?= $punto->hasValue('jornada') ? $this->Html->link($punto->jornada->nombre, ['controller' => 'Jornadas', 'action' => 'view', $punto->jornada->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Tipo Tiro') ?></th>
                    <td><?= $punto->hasValue('tipo_tiro') ? $this->Html->link($punto->tipo_tiro->nombre, ['controller' => 'TipoTiros', 'action' => 'view', $punto->tipo_tiro->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($punto->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Cantidad Puntos') ?></th>
                    <td><?= $this->Number->format($punto->cantidad_puntos) ?></td>
                </tr>
                <tr>
                    <th><?= __('Creado') ?></th>
                    <td><?= h($punto->creado) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modificado') ?></th>
                    <td><?= h($punto->modificado) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>