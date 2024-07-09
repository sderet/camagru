<?php
        define('ROOT_PATH', dirname(__FILE__));

        //These are the defined authentication environment in the db service
        $database = "MYSQL_DATABASE";
        $server = 'db';
        $user = 'MYSQL_USER';
        $pass = 'MYSQL_PASSWORD';

        // check the MySQL connection status
        $mysqli = new mysqli($server, $user, $pass, $database);
        if ($mysqli->connect_error) {
                die("Connection failed: " . $mysqli->connect_error);
        }

        function logout() {
                session_unset();
                session_destroy();
                header("location: /");
                exit;
        }
?>