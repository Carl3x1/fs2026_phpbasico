<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Problema NO.2</h1>
    </header>
    <main>
        <p>
            Solicitar un numero e indicar si este es positivo, negativo o neutro.
        </p>
        <form action="objetos/objetoSolucion2.php" method="post">
            <label for="num_valor">Ingrese un número</label>
            <input type="number" step="any" name="num_valor" id="num_valor" required>
            <br>
            <button type="submit" name="btn_verificar" id="btn_verificar">Verificar Número</button>
        </form>
    </main>
</body>
</html>
