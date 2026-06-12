<?php
echo '<link rel="stylesheet" href="../style.css">';
    require_once "../clases/Solucion5.php";
    $solucion5 = new Solucion5();
    $solucion5->setValor1($_POST['num_valor1']);
    $solucion5->setValor2($_POST['num_valor2']);
    /*isset verificamos si se creo(se dio click) en btn_general*/
    if(isset($_POST['btn_generar'])){
        $solucion5->generarNumeros();
    }
    if(isset($_POST['btn_mayor_menor'])){
        $solucion5->verificarMayorMenor();
    }
?>
