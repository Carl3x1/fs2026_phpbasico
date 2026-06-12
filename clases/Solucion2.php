<?php
    class Solucion2{
        public $valor;
        public function setValor($valor){
            $this->valor = $valor;
        }
        public function getValor(){
            return $this->valor;
        }
        public function verificarNumero(){
            if($this->valor > 0){
                echo "El numero ". $this->valor . " es positivo";
            } elseif($this->valor < 0){
                echo "El numero ". $this->valor . " es negativo";
            } else{
                echo "El numero ". $this->valor . " es neutro";
            }
        }
    }
?>