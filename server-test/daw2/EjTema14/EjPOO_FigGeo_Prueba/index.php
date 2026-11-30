<?php
    require_once __DIR__ . '/files/Funciones.php';

    figuras_geometricas();

    $figuras = [
        new Rectangulo(120, 80, '#2563eb'),
        new Circulo(50, '#059669'),
    ];

    foreach ($figuras as $figura) {
        echo 'Área: ' . round($figura->calcularArea(), 2) . '<br>';
        echo 'Perímetro: ' . round($figura->calcularPerimetro(), 2) . '<br>';
        echo '<svg width="200" height="200">' . $figura->renderSvg() . '</svg><br>';
    }
?>