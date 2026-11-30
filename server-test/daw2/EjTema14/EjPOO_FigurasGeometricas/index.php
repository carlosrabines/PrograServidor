<?php
    require_once __DIR__ . '/files/Funciones.php';
    require_once __DIR__ . '/MiCabecera.php';

    session_start();

    if (isset($_POST['accion'])) {
        if ($_POST['accion'] === 'Reiniciar') {
            session_unset();
        }

        if ($_POST['accion'] === 'Enviar') {
            if (isset($_POST['rectangulo']) || isset($_POST['triangulo']) ||
                isset($_POST['circulo']) || isset($_POST['cuadrado'])) {

                guarda_sesiones();        
                header('Location: visualiza_figuras.php');
                exit();
            }
        }
    } else {
        session_unset();
    }


    $cabecera = new MiCabecera(
        'Figuras Geometricas',
        'Selección y Configuración',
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
        
            $mi_Heredoc = pantalla_inicio();
            echo $mi_Heredoc;
       ?>
    </main>
</body>
</html>
