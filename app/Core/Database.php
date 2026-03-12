<?php

namespace App\Core;

use PDO;
use PDOException;

final class Database
{
    private static ?PDO $connection = null;

    public static function connection(): PDO
    {
        if (self::$connection !== null) {
            return self::$connection;
        }

        $host = (string) appConfig('db.host');
        $name = (string) appConfig('db.name');
        $user = (string) appConfig('db.user');
        $pass = (string) appConfig('db.pass');
        $charset = (string) appConfig('db.charset');

        try {
            self::$connection = new PDO(
                "mysql:host={$host};dbname={$name};charset={$charset}",
                $user,
                $pass,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        } catch (PDOException $exception) {
            http_response_code(500);
            die('Erro ao conectar com o banco de dados.');
        }

        return self::$connection;
    }
}
