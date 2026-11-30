<?php
    require_once __DIR__ . '/files/Funciones.php';
    require_once __DIR__ . '/MiCabecera.php';

    session_start();

    if (!isset($_SESSION['rectangulo']) && !isset($_SESSION['triangulo']) &&
        !isset($_SESSION['circulo']) && !isset($_SESSION['cuadrado'])) {
        header('Location: index.php');
        exit();
    } else {
        if (isset($_POST['accion'])) {
            if ($_POST['accion'] === 'Reiniciar') {
                session_unset();
                header('Location: index.php');
                exit();
            }
            if ($_POST['accion'] === 'Volver') {
                header('Location: index.php');
                exit();
            }
        }
    }

    $figuras = [];

    $html_figuras = "";
    
    $html_figuras = muestra_resultados();

    $cabecera = new MiCabecera(
        'Figuras Geometricas',
        'Visualiza Figuras Geométricas',
    );

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Figuras Geometricas</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?= $cabecera ?>
    <main>
        <?php
        
            $mi_Heredoc = pantalla_visualiza($html_figuras);
            echo $mi_Heredoc;
       ?>
    </main>
</body>
</html>
