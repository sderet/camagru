<?php
        //These are the defined authentication environment in the db service

        $servername = "127.0.0.1";

        // The MySQL service named in the docker-compose.yml.
        $database = 'db';

        // Database use name
        $user = 'MYSQL_USER';

        //database user password
        $pass = 'MYSQL_PASSWORD';

        // check the MySQL connection status
        $mysqli = new mysqli($database, $user, $pass);
        if ($mysqli->connect_error) {
                die("Connection failed: " . $mysqli->connect_error);
        } else {
                echo "Connected to MySQL server successfully!";
        }
?>