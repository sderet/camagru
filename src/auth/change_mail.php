<?php
	require_once "../config.php";
	require_once ROOT_PATH . "/helpers/setters.php";
	require_once ROOT_PATH . "/helpers/getters.php";
	session_start();
 
	require ROOT_PATH . "/auth/is_logged.php";
	require_once ROOT_PATH . "/api/mail.php";

    $new_mail = '';
	$error_text = '';

	if($_SERVER["REQUEST_METHOD"] == "POST" && !empty(trim($_POST['new_mail']))){
        $new_mail = trim($_POST['new_mail']);
		$current_password = trim($_POST['current_password']);

		// Check if all fields are set properly
        if ( !isset($_POST['new_mail']) || !isset($_POST['current_password']) ||
                empty($new_mail) || empty($current_password))
            $error_text .= "All fields are required.<br>";
            
		if (!filter_var($new_mail, FILTER_VALIDATE_EMAIL))
            $error_text .= "Email address is invalid.<br>";
        
		if (!$error_text) {
			if (check_correct_password($current_password, $pdo)) {
				$stmt = $pdo->prepare("SELECT id FROM users WHERE mail = ?");

				if ($stmt->execute([$new_mail]) == false) {
					$error_text = "Something went wrong. Please try again later!<br>";
					$error_text .= $stmt->error;
					die();
				}

				if ($stmt->rowCount() > 0)
					$error_text .= "An user already exists with this email address. Please use a different address.<br>";

					
				if (!$error_text) {
					$mail_confirm_id = uniqid("", true);

					// Add the new user in the database
					$stmt = $pdo->prepare("UPDATE users SET mail = ?, confirmed_mail = 0, mail_confirm_id = ? WHERE id = ?");
					if ($stmt == false) {
						$error_text = "Something went wrong. Please try again later!<br>";
						$error_text .= $stmt->error;
						die();
					}

					if ($stmt->execute([$new_mail, $mail_confirm_id, $_SESSION["id"]])) {
						sendConfirmationMail($new_mail, $mail_confirm_id);

						
						if (!isset($_SESSION))
						{
							session_name("camagru");
							session_start();
						}
						session_unset();
						session_destroy();
						header("Location: confirm_mail");
					}
					else {
						$error_text = "Something went wrong. Please try again later!<br>";
						$error_text .= $stmt->error;
					}
				}
			}
			else
				$error_text = "Current password is incorrect.<br>";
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
			<form action="change_mail.php" method="post" class="main-content-container">
                                <label for="current_password">Current password:</label>
				<input id="current_password" type="password" name="current_password" required="true" value="" />
                <h3>Make sure your new email address is correct! Your account will be locked until you validate it through the new address.</h3>

                                <label for="new_mail">New mail:</label>
				<input id="new_mail" type="mail" name="new_mail" required="true" value="" />

				<div class="error-text">
					<?php echo $error_text ?>
				</div>

				<input type="submit" value="Confirm">
			</form>
		</div>

		<?php include(ROOT_PATH . "/templates/footer.php"); ?>
	</body>
</html>