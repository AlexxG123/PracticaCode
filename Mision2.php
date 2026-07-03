<?php
// =========================================================
// MISION 03 :: Cazador de tesoros
// Adivina el numero secreto del 1 al 50
// Archivo: adivina.php
// =========================================================
session_start(); // activa la "memoria" entre recargas de pagina

// Si NO existe un numero secreto, creamos uno nuevo
if (!isset($_SESSION["secreto"])) {
    $_SESSION["secreto"]  = rand(1, 50);
    $_SESSION["intentos"] = 0;
}

$mensaje = "Estoy pensando un numero del 1 al 50... adivinalo!";
$color   = "#00ff66";

// ¿El jugador disparo una propuesta?
if (isset($_POST["propuesta"])) {

    $propuesta = intval($_POST["propuesta"]);
    $_SESSION["intentos"]++;

    if ($propuesta < $_SESSION["secreto"]) {
        $mensaje = "Muy bajo... apunta MAS ALTO.";
        $color   = "#ffb800";
    } elseif ($propuesta > $_SESSION["secreto"]) {
        $mensaje = "Muy alto... baja UN POCO.";
        $color   = "#ffb800";
    } else {
        $mensaje = "CORRECTO! El numero era " . $_SESSION["secreto"] .
                   ". Lo lograste en " . $_SESSION["intentos"] . " intentos.";
        $color   = "#00ff66";
        // Reiniciamos para una nueva partida
        unset($_SESSION["secreto"]);
        unset($_SESSION["intentos"]);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cazador de Tesoros</title>
</head>
<body style="font-family:sans-serif; background:#0a0a12; color:#e6e6e6;">

    <div style="max-width:460px; margin:40px auto; padding:24px; text-align:center;
                border:2px solid #00ff66; border-radius:14px;
                box-shadow:0 0 22px #00ff66;">

        <h1 style="color:#00ff66;">Cazador de Tesoros</h1>

        <p style="color:<?php echo $color; ?>; font-size:18px;">
            <?php echo $mensaje; ?>
        </p>

        <form method="post">
            <input type="number" name="propuesta" min="1" max="50" required
                   style="padding:8px; width:60%;">
            <br><br>
            <button type="submit"
                    style="padding:10px 18px; background:#00ff66; color:#0a0a12;
                           border:none; border-radius:8px; cursor:pointer;
                           font-weight:bold;">
                Disparar
            </button>
        </form>
    </div>

</body>
</html>