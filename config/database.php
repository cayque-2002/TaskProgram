<?php

class Database {

    public static function getConnection() {
        $host = "localhost";
        $dbname = "taskprogram";
        $user = "root";
        $pass = "";

        try {
            return new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
        } catch (PDOException $e) {
            die("Erro de conexão: " . $e->getMessage());
        }
    }
}