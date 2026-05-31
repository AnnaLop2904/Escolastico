<?php

class Database {
    
    public static function connect(){
        try {
            $pdo = new PDO("mysql:host=localhost;dbname=escolastico", "root", "");
            // Esto ayuda a que PHP te avise si hay errores en tus consultas SQL
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            return $pdo; // <-- ¡Esta es la línea que faltaba!
            
        } catch (PDOException $e) {
            echo "Error en la conexión: " . $e->getMessage();
            exit;
        }
    }

}

?>