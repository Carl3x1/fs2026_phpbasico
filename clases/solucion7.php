<?php
    class Solucion7{
        private $texto;
        public function setTexto($texto){
            $this->texto = $texto;
        }
        public function getTexto(){
            return $this->texto;
        }
        public function mostrarCaracteres(){ 
            $longitud = strlen($this->texto);
            echo "<table border='1' style='border-collapse: collapse; text-align: center; margin-top: 10px;'>";
            echo "<tr><th style='padding: 10px;'>Caracteres</th></tr>";
            for($i = 0; $i < $longitud; $i += 2){
                $letra = substr($this->texto, $i, 2);
                echo "<tr><td style='padding: 10px;'>" . $letra . "</td></tr>";
            }
            echo "</table>";
        }
    }
?>