<?php
echo '<link rel="stylesheet" href="../style.css">';
include '../clases/Solucion4.php';
$valor = $_POST['num_valor'];
$solucion4 = new Solucion4();
$solucion4->setValor($valor);
$solucion4->generarTabla();
?>
