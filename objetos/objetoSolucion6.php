<?php
echo '<link rel="stylesheet" href="../style.css">';
include '../clases/Solucion6.php';

if(isset($_POST['palabra']) && isset($_POST['accion'])){
    $palabra = $_POST['palabra'];
    $accion = $_POST['accion'];

    $solucion6 = new Solucion6();
    $solucion6->setPalabra($palabra);

    if ($accion == "primer_digito") {
        $solucion6->primerDigito();
    } elseif ($accion == "ultimo_digito") {
        $solucion6->ultimoDigito();
    } elseif ($accion == "caracteres") {
        $solucion6->mostrarCaracteres();
    }
} else {
    echo "Faltan datos por enviar.";
}
?>
