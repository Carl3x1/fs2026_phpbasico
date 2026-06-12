<?php
echo '<link rel="stylesheet" href="../style.css">';
include '../clases/Solucion3.php';
$valor1 = $_POST['num_valor1'];
$valor2 = $_POST['num_valor2'];
$valor3 = $_POST['num_valor3'];
$solucion3 = new Solucion3();
$solucion3->setValor1($valor1);
$solucion3->setValor2($valor2);
$solucion3->setValor3($valor3);
$solucion3->verificarNumero();
$solucion3->verificarMenor();
$solucion3->verificarMedio();
?>
