<?php
        define('ROOT_PATH', dirname(__FILE__));

        //These are the defined authentication environment in the db service
        $database = "MYSQL_DATABASE";
        $server = 'db';
        $user = 'MYSQL_USER';
        $pass = 'MYSQL_PASSWORD';

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        
        // check the MySQL connection status
        $mysqli = new mysqli($server, $user, $pass, $database);
        if ($mysqli->connect_error) {
                die("Connection failed: " . $mysqli->connect_error);
        }
?>