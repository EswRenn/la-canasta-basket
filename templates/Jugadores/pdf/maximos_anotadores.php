<?php
// templates/Jugadores/pdf/maximos_anotadores.php

// 1. FORZAMOS LA OBTENCIÓN DE LA VARIABLE si no fue inyectada automáticamente
// ESTA LÍNEA DEBE PERMANECER para asegurar el acceso a la data.
if (!isset($anotadores)) {
    $anotadores = $this->get('anotadores'); 
}
if (!isset($title)) {
    $title = $this->get('title');
}

// Opcional: Si $anotadores es nulo, lo inicializamos.
if (empty($anotadores)) {
    $anotadores = new \Cake\Collection\Collection([]);
}

?>
<style>
    body { font-family: sans-serif; }
    h1 { color: #333; }
    table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
    th { background-color: #f2f2f2; }
</style>

<h1><?= h($title) ?></h1>

<table>
    <thead>
        <tr>
            <th>Posición</th>
            <th>Nombre Completo</th>
            <th>Equipo</th>
            <th>Total Puntos</th>
        </tr>
    </thead>
    <tbody>
    <?php 
    $posicion = 1;
    // 2. Usamos 'echo' o '<=?' para IMPRIMIR la data directamente.
    foreach ($anotadores as $anotador): 
    ?>
        <tr>
            <td><?= $posicion++ ?></td>
            <td><?= h($anotador->nombre_completo) ?></td>
            <td><?= h($anotador->nombre_equipo) ?></td>
            <td><?= $anotador->total_puntos ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>