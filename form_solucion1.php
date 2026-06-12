<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solucion NO.1</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Problema NO.1</h1>
    </header>
    <main>
        <p>
            Solicitar nombre, curso y cinco notas y con ello calcular el promedio. Mostrar el nombre del curso, nombre de la persona y el promedio obtenido.
        </p>
        <form action="objetos/objetoSolucion1.php" method="post">
            <label for="txt_nombre">Nombre</label>
            <input type="text" name="txt_nombre" id="txt_nombre" required>
            <br>
            <label for="txt_curso">Curso</label>
            <input type="text" name="txt_curso" id="txt_curso" required>
            <br>
            <label for="num_nota1">Nota 1</label>
            <input type="number" step="0.01" name="num_nota1" id="num_nota1" required>
            <br>
            <label for="num_nota2">Nota 2</label>
            <input type="number" step="0.01" name="num_nota2" id="num_nota2" required>
            <br>
            <label for="num_nota3">Nota 3</label>
            <input type="number" step="0.01" name="num_nota3" id="num_nota3" required>
            <br>
            <label for="num_nota4">Nota 4</label>
            <input type="number" step="0.01" name="num_nota4" id="num_nota4" required>
            <br>
            <label for="num_nota5">Nota 5</label>
            <input type="number" step="0.01" name="num_nota5" id="num_nota5" required>
            <br>
            <button type="submit" name="btn_calcular" id="btn_calcular">Calcular Promedio</button>
        </form>
    </main>
</body>
</html>
