<?php
	require_once "../config.php";
	require_once ROOT_PATH . "/api/mail.php";
        
	session_start();
 
	// Redirect if logged in
	if(isset($_SESSION["logged"]) && $_SESSION["logged"] === true){
	    header("location: /");
	    exit;
	}

	// Destroy the session if it isn't already logged in, so we can start a session anew later
	session_unset();
	session_destroy();

        $mail = '';
	$error_text = '';

	if($_SERVER["REQUEST_METHOD"] == "POST"){
		$mail = trim($_POST['mail']);

                $mail_confirm_id = uniqid("", true);

                // Add the new user in the database
                $stmt = $mysqli->prepare("UPDATE users SET mail_confirm_id = ? WHERE mail = ? AND confirmed_mail = 0");
                if ($stmt == false) {
                        $error_text = "Something went wrong. Please try again later!<br>";
                        $error_text .= $stmt->error;
                        die();
                }
                
                $stmt->bind_param("ss", $mail_confirm_id, $mail);

                if ($stmt->execute()) {
                        $stmt->store_result();

                        if ($stmt->affected_rows != 1)
                                $error_text = "The address provided was incorrect, or your email has already been confirmed.";
                        else {
                                sendConfirmationMail($mail, $mail_confirm_id);
                                header("Location: confirm_mail");
                        }
                }
                else {
                        $error_text = "Something went wrong. Please try again later!<br>";
                        $error_text .= $stmt->error;
                }
        }
?>

<!DOCTYPE html>
<html>
	<head>
		<?php include(ROOT_PATH . "/templates/head.php"); ?>
	</head>


	<body>
                <header>
		        <?php include(ROOT_PATH . "/templates/header.php"); ?>
                </header>

		<div class="body-container">
			<form action="new_confirm_mail.php" method="post" class="main-content-container">
                               	<label for="mail">Email address:</label>
                                <input id="mail" type="mail" name="mail" required="true" value="<?php echo $mail; ?>" />

				<div class="error-text">
					<?php echo $error_text ?>
				</div>

				<input type="submit" value="Confirm">
			</form>
		</div>

		<?php include(ROOT_PATH . "/templates/footer.php"); ?>
	</body>
</html>