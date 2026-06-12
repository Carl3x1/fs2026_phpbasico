<?php
class Solucion1{
    public $nombre;
    public $curso;
    public $notas = [];
    public function setNombre($nombre){
        $this->nombre = $nombre;
    }
    public function setCurso($curso){
        $this->curso = $curso;
    }
    public function setNotas($notas){
        $this->notas[] = $notas;
    }
    public function getNombre(){
        return $this->nombre;
    }
    public function getCurso(){
        return $this->curso;
    }
    public function getNotas(){
        return $this->notas;
    }
    public function calcularPromedio(){
        $suma = 0;
        foreach($this->notas as $nota){
            $suma += $nota;
        }
        echo "Promedio: ".$suma / count($this->notas);
    }
    public function mostrarResultado(){
        echo "Nombre: " . $this->nombre . "<br>";
        echo "Curso: " . $this->curso . "<br>";
        $this->calcularPromedio();
    }
}
?>