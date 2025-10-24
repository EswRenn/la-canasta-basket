<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Punto $punto
 * @var \Cake\Collection\CollectionInterface|string[] $jugadors
 * @var \Cake\Collection\CollectionInterface|string[] $jornadas
 * @var \Cake\Collection\CollectionInterface|string[] $tipoTiros
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Puntos'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="puntos form content">
            <?= $this->Form->create($punto) ?>
            <fieldset>
                <legend><?= __('Add Punto') ?></legend>
                <?php
                    echo $this->Form->control('jugador_id', ['options' => $jugadors]);
                    echo $this->Form->control('jornada_id', ['options' => $jornadas]);
                    echo $this->Form->control('tipo_tiro_id', ['options' => $tipoTiros]);
                    echo $this->Form->control('cantidad_puntos');
                    echo $this->Form->control('creado', ['empty' => true]);
                    echo $this->Form->control('modificado', ['empty' => true]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
