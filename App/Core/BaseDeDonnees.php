<?php
namespace App\Core;

use PDO;

class BaseDeDonnees {
    private static $instance = null;

    public static function getInstance() {
        if(self::$instance === null){
            $host = 'localhost';
            $db   = 'gestionscolaire';
            $user = 'root';
            $pass = '';
            $charset = 'utf8mb4';

            $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
            self::$instance = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
        }
        return self::$instance;
    }
}
