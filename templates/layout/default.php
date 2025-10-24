<?php
/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * @var \App\View\AppView $this
 */

$cakeDescription = 'La Canasta Basket';
?>
<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?= $cakeDescription ?>:
        <?= $this->fetch('title') ?>
    </title>
    <?= $this->Html->meta('icon') ?>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <?= $this->Html->css(['normalize.min', 'milligram.min', 'cake']) ?>
    
    <?= $this->Html->css('sidebar') ?> 

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>
<body>
    
    <div class="app-wrapper"> 
        
        <aside class="sidebar-left">
            <div class="sidebar-header">
                <?= $this->Html->link('La Canasta Basket', ['controller' => 'Jugadores', 'action' => 'menu'], ['class' => 'app-title']) ?>
                </div>
            
            <nav class="sidebar-nav">
                <h4>MENU PRINCIPAL</h4>
                <?= $this->Html->link('<i class="fas fa-home"></i> <span>Inicio</span>', ['controller' => 'Jugadores', 'action' => 'menu'], ['escape' => false]) ?>
                
                <h4>GESTIÓN</h4>
                <?= $this->Html->link('<i class="fas fa-users"></i> <span>Jugadores</span>', ['controller' => 'Jugadores', 'action' => 'index'], ['escape' => false]) ?>
                <?= $this->Html->link('<i class="fas fa-shield-alt"></i> <span>Equipos</span>', ['controller' => 'Equipos', 'action' => 'index'], ['escape' => false]) ?>
                
                <h4>REPORTES</h4>
                <?= $this->Html->link('<i class="fas fa-trophy"></i> <span>Máx. Anotadores</span>', ['controller' => 'Jugadores', 'action' => 'maximosAnotadores'], ['escape' => false]) ?>
                <?= $this->Html->link('<i class="fas fa-list-check"></i> <span>Lista General</span>', ['controller' => 'Jugadores', 'action' => 'listaGeneral'], ['escape' => false]) ?>
            </nav>
        </aside>

        <main class="main-content">
            <header>
                <div class="container clearfix">
                    <span class="site-title"><?= $this->fetch('title') ?></span>
                </div>
            </header>
            
            <div class="content-body container">
                <?= $this->Flash->render() ?>
                <?= $this->fetch('content') ?>
            </div>
        </main>

    </div>
    
    </body>
</html>
