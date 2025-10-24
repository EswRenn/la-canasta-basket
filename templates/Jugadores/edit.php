<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Jugadore $jugadore
 * @var string[]|\Cake\Collection\CollectionInterface $equipos
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            
            <?php 
                // Asegúrate que esta variable exista en tu controlador
                $jugador = $jugador ?? new \App\Model\Entity\Jugadore(); 
            ?>

            <?= $this->Html->link(__('View'), ['action' => 'view', $jugador->id], ['class' => 'side-nav-item']) ?>
            
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $jugador->id], // CORRECCIÓN: Usar $jugador
                ['confirm' => __('Are you sure you want to delete # {0}?', $jugador->id), 'class' => 'side-nav-item'] // CORRECCIÓN: Usar $jugador
            ) ?>
            
            <?= $this->Html->link(__('List Jugadores'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="jugadores form content">
            <?= $this->Form->create($jugador, ['type' => 'file']) ?>
            <fieldset>
                <legend><?= __('Edit Jugadore') ?></legend>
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
