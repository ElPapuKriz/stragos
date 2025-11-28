<?php
// Establecer la conexión a la base de datos
    class conexion{

        private $servidor = "sql113.infinityfree.com";
        private $bd = "if0_39628714_bdstragos";
        private $charset = "utf8mb4"; 
        private $usuario = "if0_39628714";
        private $contraseña = "W4uXfDUbGpEb";
        private $conexion; 


/*          private $servidor = "localhost";
        private $bd = "bd_stragos";
        private $charset = "utf8mb4";
        private $usuario = "root";
        private $contraseña = "";
        private $conexion; 
           */
        public function __construct() {
            try {
                $this->conexion = new PDO("mysql:host={$this->servidor};
                dbname={$this->bd};charset={$this->charset}",
                 $this->usuario,
                  $this->contraseña);

                $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            } catch (PDOException $e) {
                            
                echo "Error de conexión: " . $e->getMessage();
            }
        }
        
        // Método para obtener la conexión

        public function getConexion() {
            
            return $this->conexion;
        }
    }


    
    
?>