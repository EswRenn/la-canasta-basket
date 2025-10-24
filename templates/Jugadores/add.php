<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Jugadore $jugadore
 * @var \Cake\Collection\CollectionInterface|string[] $equipos
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Jugadores'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="jugadores form content">
            <?= $this->Form->create($jugador, ['type' => 'file']) ?>
            <fieldset>
                <legend><?= __('Add Jugadore') ?></legend>
                <?php
                    echo $this->Form->control('equipo_id', ['options' => $equipos]);
                    echo $this->Form->control('nombre');
                    echo $this->Form->control('apellido');
                    echo $this->Form->control('fecha_nacimiento');
                    echo $this->Form->control('foto', ['type' => 'file']);
                    echo $this->Form->control('creado', ['empty' => true]);
                    echo $this->Form->control('modificado', ['empty' => true]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
