<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Equipo $equipo
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Equipos'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="equipos form content">
            <?= $this->Form->create($equipo, ['type' => 'file']) ?>
            <fieldset>
                <legend><?= __('Add Equipo') ?></legend>
                <?php
                    echo $this->Form->control('nombre');
                    
                    // CAMBIO 2: Cambiamos el control 'logo' a tipo 'file' para que sea un campo de subida.
                    echo $this->Form->control('logo', ['type' => 'file']);
                    
                    // Opcional: Generalmente los campos 'creado' y 'modificado' se gestionan automáticamente en CakePHP
                    // y no se muestran en el formulario, a menos que necesites modificarlos manualmente.
                    // Los dejaremos como estaban por si acaso.
                    echo $this->Form->control('creado', ['empty' => true]);
                    echo $this->Form->control('modificado', ['empty' => true]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
