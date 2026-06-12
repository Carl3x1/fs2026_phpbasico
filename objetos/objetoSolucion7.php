<?php
echo '<link rel="stylesheet" href="../style.css">';
include '../clases/solucion7.php';
$texto = $_POST['texto'];
$solucion7 = new Solucion7();
$solucion7->setTexto($texto);
$solucion7->mostrarCaracteres();
?>
