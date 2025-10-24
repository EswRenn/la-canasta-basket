<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Punto $punto
 * @var string[]|\Cake\Collection\CollectionInterface $jugadors
 * @var string[]|\Cake\Collection\CollectionInterface $jornadas
 * @var string[]|\Cake\Collection\CollectionInterface $tipoTiros
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $punto->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $punto->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Puntos'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="puntos form content">
            <?= $this->Form->create($punto) ?>
            <fieldset>
                <legend><?= __('Edit Punto') ?></legend>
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
