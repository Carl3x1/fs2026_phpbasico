<?php
echo '<link rel="stylesheet" href="../style.css">';
    require_once "../clases/Solucion1.php";
    $solucion1 = new Solucion1();
    $solucion1->setNombre($_POST['txt_nombre']);
    $solucion1->setCurso($_POST['txt_curso']);
    $solucion1->setNotas($_POST['num_nota1']);
    $solucion1->setNotas($_POST['num_nota2']);
    $solucion1->setNotas($_POST['num_nota3']);
    $solucion1->setNotas($_POST['num_nota4']);
    $solucion1->setNotas($_POST['num_nota5']);
    $solucion1->mostrarResultado();
?>
