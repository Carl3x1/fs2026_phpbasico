<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Problema NO.7</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Problema NO.7</h1>
    </header>
    <main>
        <p>
            Solicitar un texto y mostrar de 2 en 2 los caracteres que lo conforman, mostrar el resultado en el cuerpo de la página.
        </p>
        <form action="objetos/objetoSolucion7.php" method="post">
            <label for="texto">Ingrese un texto:</label>
            <input type="text" name="texto" id="texto" required>
            <br><br>
            <button type="submit" name="btn_procesar" id="btn_procesar">Procesar Texto</button>
        </form>
    </main>
</body>
</html>
