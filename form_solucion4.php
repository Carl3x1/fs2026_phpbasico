<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Problema NO.4</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Problema NO.4</h1>
    </header>
    <main>
        <p>
            Solicitar un número y mostrar la tabla de multiplicación de dicho valor.
        </p>
        <form action="objetos/objetoSolucion4.php" method="post">
            <label for="num_valor">Ingrese un número</label>
            <input type="number" step="any" name="num_valor" id="num_valor" required>
            <br>
            <button type="submit" name="btn_calcular" id="btn_calcular">Mostrar Tabla</button>
        </form>
    </main>
</body>
</html>
