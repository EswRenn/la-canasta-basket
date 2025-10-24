<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Jugadore> $jugadores
 */
?>
<div class="jugadores index content">
    <?= $this->Html->link(__('New Jugadore'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Jugadores') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('equipo_id') ?></th>
                    <th><?= $this->Paginator->sort('nombre') ?></th>
                    <th><?= $this->Paginator->sort('apellido') ?></th>
                    <th><?= $this->Paginator->sort('fecha_nacimiento') ?></th>
                    <th><?= $this->Paginator->sort('foto') ?></th>
                    <th><?= $this->Paginator->sort('creado') ?></th>
                    <th><?= $this->Paginator->sort('modificado') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($jugadores as $jugadore): ?>
                <tr>
                    <td><?= $this->Number->format($jugadore->id) ?></td>
                    <td><?= $jugadore->hasValue('equipo') ? $this->Html->link($jugadore->equipo->nombre, ['controller' => 'Equipos', 'action' => 'view', $jugadore->equipo->id]) : '' ?></td>
                    <td><?= h($jugadore->nombre) ?></td>
                    <td><?= h($jugadore->apellido) ?></td>
                    <td><?= h($jugadore->fecha_nacimiento) ?></td>
                    <td><?= h($jugadore->foto) ?></td>
                    <td><?= h($jugadore->creado) ?></td>
                    <td><?= h($jugadore->modificado) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $jugadore->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $jugadore->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $jugadore->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $jugadore->id),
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