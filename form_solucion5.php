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
        <h1>Problema NO.5</h1>
    </header>
    <main>
        <p>
            Solicitar 2 numeros y mostrar los numeros pares existentes entre los valores
        </p>
        <form action="objetos/objetoSolucion5.php" method="post">
            <label for="num_valor1">Primer Valor</label>
            <input type="number" name="num_valor1" id="num_valor1">
            <br>
            <label for="num_valor2">Segundo Valor</label>
            <input type="number" name="num_valor2" id="num_valor2">
            <br>
            <button type="submit" name="btn_generar" id="btn_generar">Generar Numeros</button>
            <button type="submit" name="btn_mayor_menor" id="btn_mayor_menor">Mayor/Menor</button>
        </form>
    </main>
</body>
</html>
