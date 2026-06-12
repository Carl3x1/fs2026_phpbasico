<?php
    class Solucion6{
        public $palabra;
        public function setPalabra($palabra){
            $this->palabra = $palabra;
        }
        public function getPalabra(){
            return $this->palabra;
        }
        public function primerDigito(){
            $primera = substr($this->palabra, 0, 1);
            echo "<table border='1' style='border-collapse: collapse; text-align: center; margin-top: 10px;'>";
            echo "<tr><th style='padding: 10px;'>Primer dígito</th></tr>";
            echo "<tr><td style='padding: 10px;'>" . $primera . "</td></tr>";
            echo "</table>";
        }
        public function ultimoDigito(){
            $ultima = substr($this->palabra, -1);
            echo "<table border='1' style='border-collapse: collapse; text-align: center; margin-top: 10px;'>";
            echo "<tr><th style='padding: 10px;'>Último dígito</th></tr>";
            echo "<tr><td style='padding: 10px;'>" . $ultima . "</td></tr>";
            echo "</table>";
        }
        public function mostrarCaracteres(){
            $longitud = strlen($this->palabra);
            echo "<table border='1' style='border-collapse: collapse; text-align: center; margin-top: 10px;'>";
            echo "<tr><th style='padding: 10px;'>Caracteres</th></tr>";
            for($i = 0; $i < $longitud; $i++){
                $letra = substr($this->palabra, $i, 1);
                echo "<tr><td style='padding: 10px;'>" . $letra . "</td></tr>";
            }
            echo "</table>";
        }
    }
?>
