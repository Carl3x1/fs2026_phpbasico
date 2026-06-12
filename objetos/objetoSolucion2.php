<?php
echo '<link rel="stylesheet" href="../style.css">';
include '../clases/Solucion2.php';
$valor = $_POST['num_valor'];
$solucion2 = new Solucion2();
$solucion2->setValor($valor);
$solucion2->verificarNumero();
