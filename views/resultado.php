<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>resultado</title>
    <link rel="stylesheet" href="style3.css">
</head>

<body>
    <section class="caja1">
        <header class="header">
        <img class="logo" src="../imagenes/logo.png" alt="logo">
        <div>
            <h2>
                <?php echo htmlspecialchars($nombre); ?>
                Este es tu resultado
            </h2>
            <p>Media:
                <?php echo $media; ?>
            </p>
            <p>Desviación:
                <?php echo $desviacion; ?>
            </p>
            <a href="../views/index.html">Volver al inicio</a>

            </header>
        </div>
    </section>
</body>

</html>