<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\TiposTiro $tiposTiro
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Tipos Tiro'), ['action' => 'edit', $tiposTiro->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Tipos Tiro'), ['action' => 'delete', $tiposTiro->id], ['confirm' => __('Are you sure you want to delete # {0}?', $tiposTiro->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Tipos Tiro'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Tipos Tiro'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="tiposTiro view content">
            <h3><?= h($tiposTiro->nombre) ?></h3>
            <table>
                <tr>
                    <th><?= __('Nombre') ?></th>
                    <td><?= h($tiposTiro->nombre) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($tiposTiro->id) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>