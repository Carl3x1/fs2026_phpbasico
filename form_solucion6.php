<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Problema NO.6</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Problema NO.6</h1>
    </header>
    <main>
        <p>
            Seleccionar de una lista desplegable una palabra y usar los botones para mostrar sus dígitos.
        </p>
        <form action="objetos/objetoSolucion6.php" method="post">
            <label for="palabra">Seleccione una palabra:</label>
            <select name="palabra" id="palabra" required>
                <option value="Programacion">Programación</option>
                <option value="Desarrollo">Desarrollo</option>
                <option value="Servidor">Servidor</option>
                <option value="Internet">Internet</option>
                <option value="Navegador">Navegador</option>
            </select>
            <br><br>
            <button type="submit" name="accion" value="primer_digito">Primer digito</button>
            <button type="submit" name="accion" value="ultimo_digito">Ultimo digito</button>
            <button type="submit" name="accion" value="caracteres">Caracteres</button>
        </form>
    </main>
</body>
</html>
