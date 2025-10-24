<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Jornada $jornada
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Jornada'), ['action' => 'edit', $jornada->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Jornada'), ['action' => 'delete', $jornada->id], ['confirm' => __('Are you sure you want to delete # {0}?', $jornada->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Jornadas'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Jornada'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="jornadas view content">
            <h3><?= h($jornada->nombre) ?></h3>
            <table>
                <tr>
                    <th><?= __('Nombre') ?></th>
                    <td><?= h($jornada->nombre) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($jornada->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Fecha') ?></th>
                    <td><?= h($jornada->fecha) ?></td>
                </tr>
                <tr>
                    <th><?= __('Creado') ?></th>
                    <td><?= h($jornada->creado) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modificado') ?></th>
                    <td><?= h($jornada->modificado) ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Related Puntos') ?></h4>
                <?php if (!empty($jornada->puntos)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Jugador Id') ?></th>
                            <th><?= __('Jornada Id') ?></th>
                            <th><?= __('Tipo Tiro Id') ?></th>
                            <th><?= __('Cantidad Puntos') ?></th>
                            <th><?= __('Creado') ?></th>
                            <th><?= __('Modificado') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($jornada->puntos as $punto) : ?>
                        <tr>
                            <td><?= h($punto->id) ?></td>
                            <td><?= h($punto->jugador_id) ?></td>
                            <td><?= h($punto->jornada_id) ?></td>
                            <td><?= h($punto->tipo_tiro_id) ?></td>
                            <td><?= h($punto->cantidad_puntos) ?></td>
                            <td><?= h($punto->creado) ?></td>
                            <td><?= h($punto->modificado) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Puntos', 'action' => 'view', $punto->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Puntos', 'action' => 'edit', $punto->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'Puntos', 'action' => 'delete', $punto->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $punto->id),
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