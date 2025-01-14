<?php
        define('ROOT_PATH', dirname(__FILE__));
        session_name("camagru");
        session_set_cookie_params(
                ["lifetime" => 1800,
                "path" => "/",
                "secure" => true,
                "httponly" => true,
                "samesite" => "Strict"]
        );

        //These are the defined authentication environment in the db service
        $database = getenv('MYSQL_DATABASE');
        $server = "db";
        $user = getenv('MYSQL_USER');
        $pass = getenv('MYSQL_PASSWORD');
        $charset = 'utf8mb4';

        $dsn = "mysql:host=$server;dbname=$database;charset=$charset";
        $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_NUM,
                PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
                $pdo = new PDO($dsn, $user, $pass, $options);
        } catch (PDOException $e) {
                print "Error!: " . $e->getMessage() . "<br/>";
                die();
        }

?>