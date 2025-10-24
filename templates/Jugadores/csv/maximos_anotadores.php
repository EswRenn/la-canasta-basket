<?php
// templates/Jugadores/csv/maximos_anotadores.php

$output = ''; // Inicializar la variable de salida.

// Define las cabeceras (primera fila)
$headers = ['Posicion', 'Nombre Completo', 'Equipo', 'Total Puntos'];
$output .= implode(';', $headers) . "\n"; // Acumulamos la primera línea

$posicion = 1;
foreach ($anotadores as $anotador) {
    $row = [
        $posicion++,
        $anotador->nombre_completo,
        $anotador->nombre_equipo,
        $anotador->total_puntos
    ];
    // Acumulamos cada fila de datos
    $output .= implode(';', $row) . "\n"; 
}

// ¡CORRECCIÓN CLAVE! Devolvemos toda la cadena de datos generada.
return $output; 
?>