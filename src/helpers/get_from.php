<?php 
        require_once("../config.php");

        function get_user_from_name($name)
        {
                $stmt = $mysqli->prepare("SELECT id FROM users WHERE username = ?");
                $stmt->bind_param("s", $username);
                if ($stmt->execute() == false) {
                        $error_text = "Something went wrong. Please try again later!<br>";
                        $error_text .= $stmt->error;
                        die();
                }
                $stmt->store_result();
        }
?>