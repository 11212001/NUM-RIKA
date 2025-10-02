<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <link rel="stylesheet" href="../views/style3.css">
</head>

<body>
    <section class="caja1">
        <header class="header">
            <img class="logo" src="../imagenes/logo.png" alt="logo">
            <div>
                <h2><?php echo htmlspecialchars($nombre); ?>, este es tu resultado</h2> <!--Imprime el valor de la variable y tambien convierte caracteres especiales en entidades de html-->
                <p>Media: <?php echo round( $media); ?></p> <!-- trae el resultado de la media y lo redondea-->
                <p>Desviación: <?php echo round($desviacion,2) ; ?></p> <!--Trae resultado de la desviacion-->

                <button class="btn" onclick="window.location.href='../views/index.html'">
                    Inicio
                </button>

            </div>
        </header>
    </section>
</body>

</html>