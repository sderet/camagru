<?php
        require_once("config.php");

        function get_user_info_from_name($username, $mysqli)
        {
                $id = '';
                $mail = '';

                $stmt = $mysqli->prepare("SELECT id, mail FROM users WHERE username = ?");
                $stmt->bind_param("s", $username);
                if ($stmt->execute() == false) {
                        $error_text = "Something went wrong. Please try again later!<br>";
                        $error_text .= $stmt->error;
                        die();
                }
                $stmt->store_result();

		if ($stmt->num_rows != 1) {
			$error_text = "Was the username correct?<br>";
			$error_text .= $name;
                        die();
		}

		$stmt->bind_result($id, $mail);
		$stmt->fetch();

                return ([
                        "id" => $id,
                        "username" => $username,
                        "mail" => $mail
                ]);
        }
?>