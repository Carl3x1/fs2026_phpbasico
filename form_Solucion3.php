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
        <h1>Problema NO.3</h1>
    </header>
    <main>
        <p>
            Solicitar tres números e indicar cuál de ellos es mayor, cual el menor y cual el medio.
        </p>
        <form action="objetos/objetoSolucion3.php" method="post">
            <label for="num_valor1">Primer Número</label>
            <input type="number" step="any" name="num_valor1" id="num_valor1" required>
            <br>
            <label for="num_valor2">Segundo Número</label>
            <input type="number" step="any" name="num_valor2" id="num_valor2" required>
            <br>
            <label for="num_valor3">Tercer Número</label>
            <input type="number" step="any" name="num_valor3" id="num_valor3" required>
            <br>
            <button type="submit" name="btn_verificar" id="btn_verificar">Verificar Números</button>
        </form>
    </main>
</body>
</html>
