<?php
        //These are the defined authentication environment in the db service

        $database = "MYSQL_DATABASE";

        // The MySQL service named in the docker-compose.yml.
        $server = 'db';

        // Database user name
        $user = 'MYSQL_USER';

        //database user password
        $pass = 'MYSQL_PASSWORD';

        // check the MySQL connection status
        $mysqli = new mysqli($server, $user, $pass, $database);
        if ($mysqli->connect_error) {
                die("Connection failed: " . $mysqli->connect_error);
        }
?>