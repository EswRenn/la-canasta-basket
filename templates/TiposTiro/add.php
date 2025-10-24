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
            <?= $this->Html->link(__('List Tipos Tiro'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="tiposTiro form content">
            <?= $this->Form->create($tiposTiro) ?>
            <fieldset>
                <legend><?= __('Add Tipos Tiro') ?></legend>
                <?php
                    echo $this->Form->control('nombre');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
