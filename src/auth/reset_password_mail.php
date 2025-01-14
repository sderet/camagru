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
        $main_text = '';

	if($_SERVER["REQUEST_METHOD"] == "POST"){
		$mail = trim($_POST['mail']);

                $mail_confirm_id = uniqid("", true);

                // Add the new user in the database
                $stmt = $pdo->prepare("UPDATE users SET mail_confirm_id = ? WHERE mail = ? AND confirmed_mail = 1");
                if ($stmt == false) {
                        $error_text = "Something went wrong. Please try again later!<br>";
                        $error_text .= $stmt->error;
                        die();
                }

                if ($stmt->execute([$mail_confirm_id, $mail])) {
                        if ($stmt->rowCount() != 1)
                                $error_text = "The address provided was incorrect, or your email has not been confirmed.";
                        else {
                                sendPasswordResetMail($mail, $mail_confirm_id);
                                $main_text = "An email has been sent to your address in order to reset your password.";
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
			<form action="reset_password_mail" method="post" class="main-content-container">
                               	<label for="mail">Email address:</label>
                                <input id="mail" type="mail" name="mail" required="true" value="<?php echo $mail; ?>" />

				<div class="error-text">
					<?php echo $error_text ?>
				</div>

				<input type="submit" value="Confirm">
                                
				<div>
					<?php echo $main_text ?>
				</div>
			</form>
		</div>

		<?php include(ROOT_PATH . "/templates/footer.php"); ?>
	</body>
</html>