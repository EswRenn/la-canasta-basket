<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Punto> $puntos
 */
?>
<div class="puntos index content">
    <?= $this->Html->link(__('New Punto'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Puntos') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('jugador_id') ?></th>
                    <th><?= $this->Paginator->sort('jornada_id') ?></th>
                    <th><?= $this->Paginator->sort('tipo_tiro_id') ?></th>
                    <th><?= $this->Paginator->sort('cantidad_puntos') ?></th>
                    <th><?= $this->Paginator->sort('creado') ?></th>
                    <th><?= $this->Paginator->sort('modificado') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($puntos as $punto): ?>
                <tr>
                    <td><?= $this->Number->format($punto->id) ?></td>
                    <td><?= $punto->hasValue('jugador') ? $this->Html->link($punto->jugador->nombre, ['controller' => 'Jugadores', 'action' => 'view', $punto->jugador->id]) : '' ?></td>
                    <td><?= $punto->hasValue('jornada') ? $this->Html->link($punto->jornada->nombre, ['controller' => 'Jornadas', 'action' => 'view', $punto->jornada->id]) : '' ?></td>
                    <td><?= $punto->hasValue('tipo_tiro') ? $this->Html->link($punto->tipo_tiro->nombre, ['controller' => 'TipoTiros', 'action' => 'view', $punto->tipo_tiro->id]) : '' ?></td>
                    <td><?= $this->Number->format($punto->cantidad_puntos) ?></td>
                    <td><?= h($punto->creado) ?></td>
                    <td><?= h($punto->modificado) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $punto->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $punto->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $punto->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $punto->id),
                            ]
                        ) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>