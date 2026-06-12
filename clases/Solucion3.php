<?php
    class Solucion3{
        public $valor1;
        public $valor2;
        public $valor3;
        public function setValor1($valor1){
            $this->valor1 = $valor1;
        }
        public function setValor2($valor2){
            $this->valor2 = $valor2;
        }
        public function setValor3($valor3){
            $this->valor3 = $valor3;
        }
        public function getValor1(){
            return $this->valor1;
        }
        public function getValor2(){
            return $this->valor2;
        }
        public function getValor3(){
            return $this->valor3;
        }
        public function verificarNumero(){
            if($this->valor1 > $this->valor2 && $this->valor1 > $this->valor3){
                echo "El numero ". $this->valor1 . " es mayor";
            } elseif($this->valor2 > $this->valor1 && $this->valor2 > $this->valor3){
                echo "El numero ". $this->valor2 . " es mayor";
            } else{
                echo "El numero ". $this->valor3 . " es mayor";
            }
        }

        public function verificarMenor(){
            if($this->valor1 < $this->valor2 && $this->valor1 < $this->valor3){
                echo "<br>El numero ". $this->valor1 . " es menor";
            } elseif($this->valor2 < $this->valor1 && $this->valor2 < $this->valor3){
                echo "<br>El numero ". $this->valor2 . " es menor";
            } else{
                echo "<br>El numero ". $this->valor3 . " es menor";
            }
        }

        public function verificarMedio(){
            if(($this->valor1 > $this->valor2 && $this->valor1 < $this->valor3) || ($this->valor1 < $this->valor2 && $this->valor1 > $this->valor3)){
                echo "<br>El numero ". $this->valor1 . " es medio";
            } elseif(($this->valor2 > $this->valor1 && $this->valor2 < $this->valor3) || ($this->valor2 < $this->valor1 && $this->valor2 > $this->valor3)){
                echo "<br>El numero ". $this->valor2 . " es medio";
            } else{
                echo "<br>El numero ". $this->valor3 . " es medio";
            }
        }
    }