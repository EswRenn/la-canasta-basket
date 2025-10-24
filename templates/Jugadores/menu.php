<?php
/**
 * @var \App\View\AppView $this
 * @var string $title
 */
?>

<div class="row">
    <div class="column-responsive column-80">
        <div class="jugadores index content">
            
            <header class="menu-header">
                <h2><?= h($title) ?></h2>
                <p class="subtitle">Selecciona una opción para acceder a la gestión o a los reportes del sistema La Canasta Basket.</p>
            </header>

            <div class="menu-container">
                
                <div class="card card-gestion">
                    <i class="fas fa-user-gear card-icon gestion-color"></i>
                    <h3>Gestión de Jugadores</h3>
                    <p>Añadir, editar y ver el listado completo de todos los jugadores registrados.</p>
                    <div class="card-links">
                        <?= $this->Html->link('Ver Listado', ['action' => 'index'], ['class' => 'button primary']) ?>
                        <?= $this->Html->link('Añadir Nuevo', ['action' => 'add'], ['class' => 'button success']) ?>
                    </div>
                </div>

                <div class="card card-equipos">
                    <i class="fas fa-shield-alt card-icon equipos-color"></i>
                    <h3>Gestión de Equipos</h3>
                    <p>Crea, edita y administra los equipos que participan en el torneo.</p>
                    <div class="card-links">
                        <?= $this->Html->link('Ver Equipos', ['controller' => 'Equipos', 'action' => 'index'], ['class' => 'button primary']) ?>
                        <?= $this->Html->link('Añadir Equipo', ['controller' => 'Equipos', 'action' => 'add'], ['class' => 'button success']) ?>
                    </div>
                </div>

                <div class="card card-reportes">
                    <i class="fas fa-trophy card-icon reportes-color"></i>
                    <h3>Máximos Anotadores</h3>
                    <p>Consulta la clasificación de los jugadores con más puntos en el torneo.</p>
                    <div class="card-links button-group">
                        <?= $this->Html->link('<i class="fas fa-table"></i> Ver', ['action' => 'maximosAnotadores'], ['escape' => false, 'class' => 'button']) ?>
                        <?= $this->Html->link('<i class="fas fa-file-pdf"></i> PDF', ['action' => 'maximosAnotadores', '_ext' => 'pdf'], ['escape' => false, 'class' => 'button secondary']) ?>
                        <?= $this->Html->link('<i class="fas fa-file-csv"></i> CSV', ['action' => 'maximosAnotadores', '_ext' => 'csv'], ['escape' => false, 'class' => 'button warning']) ?>
                    </div>
                </div>
                
                <div class="card card-listas">
                    <i class="fas fa-list-check card-icon listas-color"></i>
                    <h3>Listas Generales</h3>
                    <p>Genera listados de jugadores agrupados por sus respectivos equipos.</p>
                    <div class="card-links">
                        <?= $this->Html->link('Ver Listado General', ['action' => 'listaGeneral'], ['class' => 'button tertiary']) ?>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div>

<style>
/* --------------------------------------------------------
 * ESTILOS CSS PARA EL DISEÑO DE TARJETAS (Disposición Horizontal)
 * --------------------------------------------------------
 * Se han ajustado: .card (width) y .menu-container (flex-direction y align-items)
 */

/* Estilos de Tipografía y Fondo General (Aplica al body si lo pones en default.php) */
body {
    background-color: #f4f6f9; /* Fondo muy suave para contraste */
}
.menu-header {
    text-align: center;
    padding: 20px 0;
    margin-bottom: 10px;
    border-bottom: 2px solid #e0e0e0;
}
h2 {
    font-size: 2.5em;
    color: #34495e; /* Color oscuro moderno */
    font-weight: 700;
}
.subtitle {
    color: #7f8c8d;
    font-size: 1.2em;
    margin-bottom: 0;
}

/* Colores para Iconos (Más vibrantes) */
.gestion-color { color: #3498db; }    /* Azul */
.equipos-color { color: #e74c3c; }    /* Rojo (para equipos) */
.reportes-color { color: #f1c40f; }   /* Amarillo/Oro */
.listas-color { color: #2ecc71; }     /* Verde */


/* Contenedor Flex para las Tarjetas - CAMBIOS CLAVE AQUÍ */
.menu-container {
    display: flex;
    flex-wrap: wrap;       /* Permite que las tarjetas salten a la siguiente fila si no caben */
    justify-content: center; /* Centra las tarjetas horizontalmente */
    gap: 20px;
    margin-top: 30px;
    padding-bottom: 50px;
}

/* Estilo de la Tarjeta (Ancho ajustado para que quepan 3 o 4) */
.card {
    background-color: #ffffff;
    border: none;
    border-radius: 15px;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
    padding: 30px;
    width: 280px; /* Ancho ajustado. En una pantalla grande, cabrán las 4. */
    text-align: center;
    transition: transform 0.3s ease-out, box-shadow 0.3s ease-out;
    display: flex;
    flex-direction: column;
}

.card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 25px rgba(0, 0, 0, 0.2);
}

.card-icon {
    font-size: 56px;
    margin-bottom: 15px;
    display: block;
    transition: color 0.3s;
}

.card:hover .card-icon {
    opacity: 0.9;
}

.card h3 {
    margin: 5px 0 10px 0;
    font-size: 1.6em;
    color: #2c3e50;
}

.card p {
    color: #95a5a6;
    font-size: 1em; 
    min-height: 40px; 
    flex-grow: 1; 
}

.card-links {
    margin-top: 25px;
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 10px;
}

/* Estilos de botones (Aseguramos consistencia) */
.card-links .button {
    padding: 10px 18px;
    text-decoration: none;
    border-radius: 8px;
    font-size: 1em;
    font-weight: 600;
    transition: background-color 0.2s, transform 0.1s;
}
.card-links .button:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

.card-links .button i {
    margin-right: 5px;
}

/* Colores específicos de CakePHP */
.button.primary { background-color: #3498db; color: white; border: none;}
.button.success { background-color: #2ecc71; color: white; border: none;}
.button.secondary { background-color: #95a5a6; color: white; border: none;}
.button.warning { background-color: #f39c12; color: white; border: none;}
.button.tertiary { background-color: #ecf0f1; color: #34495e; border: 1px solid #bdc3c7;}

.button-group {
    gap: 5px; 
}
.button-group .button {
    padding: 8px 12px;
    font-size: 0.9em;
}
</style>