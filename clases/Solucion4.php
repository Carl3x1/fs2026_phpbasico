<?php
    class Solucion4{
        public $valor;
        public function setValor($valor){
            $this->valor = $valor;
        }
        public function getValor(){
            return $this->valor;
        }
        public function generarTabla(){
            echo "<h3>Tabla de multiplicar del " . $this->valor . "</h3>";
            for ($i = 1; $i <= 10; $i++) {
                $resultado = $this->valor * $i;
                echo $this->valor . " x " . $i . " = " . $resultado . "<br>";
            }
        }
    }
?>
