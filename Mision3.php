<?php
// =========================================================
// MISION 05 :: Quiz Cuscatleco  (PROYECTO INTEGRADOR)
// Combina: formularios + arreglos + bucles + condicionales
// Archivo: quiz.php
// =========================================================

// Banco de preguntas. Cada una: texto, opciones y la respuesta correcta
$preguntas = [
    [
        "texto"    => "En que etiqueta vive el codigo PHP?",
        "opciones" => ["<php>", "<?php ?>", "<script>"],
        "correcta" => 1, // el indice empieza a contar en 0
    ],
    [
        "texto"    => "Como se escribe una variable en PHP?",
        "opciones" => ["#nombre", "@nombre", "\$nombre"],
        "correcta" => 2,
    ],
    [
        "texto"    => "Que instruccion imprime texto en pantalla?",
        "opciones" => ["echo", "imprimir", "mostrar"],
        "correcta" => 0,
    ],
];

$mostrarResultado = false;
$puntaje = 0;
$total   = count($preguntas);

// ¿Ya se envio el quiz?
if (isset($_POST["enviar"])) {
    $mostrarResultado = true;

    // Revisamos pregunta por pregunta
    foreach ($preguntas as $i => $pregunta) {
        $respuesta = isset($_POST["p$i"]) ? intval($_POST["p$i"]) : -1;
        if ($respuesta === $pregunta["correcta"]) {
            $puntaje++;
        }
    }
}

// Veredicto final segun el puntaje
if ($puntaje == $total) {
    $veredicto = "PERFECTO! Naciste para programar.";
} elseif ($puntaje >= $total / 2) {
    $veredicto = "Muy bien, vas por buen camino.";
} else {
    $veredicto = "Sigue practicando... tu puedes!";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Quiz Cuscatleco</title>
</head>
<body style="font-family:sans-serif; background:#0a0a12; color:#e6e6e6;">

    <div style="max-width:560px; margin:40px auto; padding:24px;
                border:2px solid #00b3ff; border-radius:14px;
                box-shadow:0 0 22px #00b3ff;">

        <h1 style="color:#00b3ff;">Quiz Cuscatleco</h1>

        <?php if (!$mostrarResultado) : ?>

            <form method="post">
                <?php foreach ($preguntas as $i => $pregunta) : ?>
                    <div style="margin-bottom:18px;">
                        <p><strong><?php echo ($i + 1) . ". " . $pregunta["texto"]; ?></strong></p>
                        <?php foreach ($pregunta["opciones"] as $j => $opcion) : ?>
                            <label style="display:block; margin:4px 0;">
                                <input type="radio" name="p<?php echo $i; ?>"
                                       value="<?php echo $j; ?>" required>
                                <?php echo htmlspecialchars($opcion); ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>

                <button type="submit" name="enviar"
                        style="padding:10px 18px; background:#00b3ff; color:#0a0a12;
                               border:none; border-radius:8px; cursor:pointer;
                               font-weight:bold;">
                    Calificar mi quiz
                </button>
            </form>

        <?php else : ?>

            <h2 style="color:#00ffd5;">
                Obtuviste <?php echo $puntaje; ?> de <?php echo $total; ?>
            </h2>
            <p style="font-size:18px;"><?php echo $veredicto; ?></p>

            <a href="quiz.php"
               style="display:inline-block; margin-top:12px; padding:10px 18px;
                      background:#00b3ff; color:#0a0a12; border-radius:8px;
                      text-decoration:none; font-weight:bold;">
                Intentar de nuevo
            </a>

        <?php endif; ?>
    </div>

</body>
</html>