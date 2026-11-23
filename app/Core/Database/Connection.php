
<?php

class Connection
{
    public static function connect()
    {
        try {

            $config = require __DIR__ . '/../../../config/database.local.php';

            $dsn = "mysql:host=" . $config['host'] .
                   ";port=" . $config['port'] .
                   ";dbname=" . $config['database'] .
                   ";charset=utf8mb4";

            $conexion = new PDO(
                $dsn,
                $config['user'],
                $config['password']
            );

            $conexion->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $conexion;

        } catch (PDOException $e) {
            error_log($e->getMessage());
            die("No se pudo conectar con la base de datos.");
        }
    }
}
