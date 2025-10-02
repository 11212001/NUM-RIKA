<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>calcular</title>
    <link rel="stylesheet" href="style2.css">
</head>

<body>
    <section class="caja1">
        <header class="header">
        <img class="logo" src="../imagenes/logo.png" alt="logo">
     
            <form action="../controllers/calculoscontroller.php" method="POST">
                <!--Recibe el nombre del usuario-->
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" required>
                <br><br>

                <!-- Recibe los números a calcular-->
                <label for="numeros">Números:</label>
                <input type="text" id="numeros" name="numeros" required placeholder="Ej: 10, 20, 30">
                <br><br>

                <button class="btn" type="submit">Calcular</button>
            </form>


            </form>
   </header>
    </section>
</body>
</body>

</html>