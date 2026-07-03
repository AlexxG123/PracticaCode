<?php
// =========================================================
// MISION 01 :: Tu primera linea de poder
// Archivo: tarjeta_dev.php
// =========================================================

// 1) VARIABLES: cajitas con nombre que guardan datos
$nombre   = "Alets";
$rango    = "Dev Aprendiz - Nivel 1";
$lenguaje = "PHP";
$pais     = "El Salvador";

// 2) Fecha y hora del SERVIDOR
date_default_timezone_set("America/El_Salvador");
$fecha = date("d/m/Y");
$hora  = date("h:i:s A");

// 3) Un arreglo de frases para elegir una AL AZAR
$frases = [
    "El codigo es magia que si funciona.",
    "Hoy escribes tu primer hechizo en PHP.",
    "Cada experto fue primero un principiante.",
];
$fraseDelDia = $frases[array_rand($frases)];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carnet Dev | <?php echo $nombre; ?></title>
</head>
<body style="font-family:sans-serif; background:#0a0a12; color:#e6e6e6;">

    <div style="max-width:420px; margin:40px auto; padding:24px;
                border:2px solid #00ffd5; border-radius:14px;
                box-shadow:0 0 22px #00ffd5;">

        <h1 style="color:#00ffd5;">CARNET DEV</h1>

        <p><strong>Nombre:</strong>   <?php echo $nombre;   ?></p>
        <p><strong>Rango:</strong>    <?php echo $rango;    ?></p>
        <p><strong>Lenguaje:</strong> <?php echo $lenguaje; ?></p>
        <p><strong>Pais:</strong>     <?php echo $pais;     ?></p>

        <hr>

        <p>Fecha: <?php echo $fecha; ?></p>
        <p>Hora del servidor: <?php echo $hora; ?></p>

        <p style="color:#ff2e97; font-style:italic;">
            "<?php echo $fraseDelDia; ?>"
        </p>
    </div>

</body>
</html>