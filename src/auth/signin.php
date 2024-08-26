<?php
	require_once "../config.php";
	require_once ROOT_PATH . "/api/mail.php";

	$username = "";
	$password = "";
	$mail = "";

	$error_text = "";

	if($_SERVER["REQUEST_METHOD"] == "POST"){
		$username = trim($_POST['username']);
		$mail = trim($_POST['mail']);
		$password = trim($_POST['password']);
		$confirmpassword = trim($_POST['confirmpassword']);

		// Check if all fields are set properly
	        if ( !isset($_POST['username'], $_POST['mail'], $_POST['password'], $_POST['confirmpassword']) ||
				empty($username) || empty($mail) || empty($password) || empty($confirmpassword))
			$error_text .= "All fields are required.<br>";

		// Regex to check username
		if(!preg_match('/^[a-zA-Z0-9_]+$/', $username))
			$error_text .= "Username can only contain letters, numbers, underscores and dots.<br>";

		if (!filter_var($mail, FILTER_VALIDATE_EMAIL))
			$error_text .= "Email address is invalid.<br>";

		if (strlen($password) < 8)
			$error_text .= "Password should be at least 8 characters long.<br>";

		if ($password != $confirmpassword)
			$error_text .= "Password doesn't match with your confirmation password.<br>";

		if (!$error_text) {
			// Find if any users with this username or mail exists already
			$stmt = $mysqli->prepare("SELECT id FROM users WHERE username = ? OR mail = ?");
			$stmt->bind_param("ss", $username, $mail);
			if ($stmt->execute() == false) {
				$error_text = "Something went wrong. Please try again later!<br>";
				$error_text .= $stmt->error;
				die();
			}
			$stmt->store_result();

			if ($stmt->num_rows > 0)
				$error_text .= "An user already exists with this username or email address. Please use a different username or email address.<br>";
			$stmt->close();
			
			if (!$error_text) {
				// Hash the password
				$hashed_password = password_hash($password, PASSWORD_BCRYPT);

				$mail_confirm_id = uniqid("", true);

				// Add the new user in the database
				$stmt = $mysqli->prepare("INSERT INTO users (username, mail, password, confirmed_mail, mail_confirm_id) VALUES (?, ?, ?, 0, ?)");
				if ($stmt == false) {
					$error_text = "Something went wrong. Please try again later!<br>";
					$error_text .= $stmt->error;
					die();
				}
				$stmt->bind_param("ssss", $username, $mail, $hashed_password, $mail_confirm_id);
				if ($stmt->execute()) {
					//sendConfirmationMail($mail, $mail_confirm_id);
					echo "mail confirm id: " . $mail_confirm_id;
					//header("Location: confirm_mail");
				}
				else {
					$error_text = "Something went wrong. Please try again later!<br>";
					$error_text .= $stmt->error;
				}
			}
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
			<form action="signin.php" method="post" class="main-content-container">
                               	<label for="username">Username:</label>
				<input id="username" type="text" name="username" required="" value="<?php echo $username; ?>" />
                                <label for="mail">Email address:</label>
				<input id="mail" type="mail" name="mail" required=""  value="<?php echo $mail; ?>" />
                                <label for="password">Password:</label>
				<input id="password" type="password" name="password" required=""  value="<?php echo $password; ?>" />
                                <label for="confirmpassword">Confirm your password:</label>
				<input id="confirmpassword" type="password" name="confirmpassword" required="" />

				<div class="error-text">
					<?php echo $error_text ?>
				</div>

				<input type="submit" value="Confirm">
			</form>
			<div class="sidebar-container">
				Already have an account?<br/>
                                <a href="/auth/login.php">Log in</a>

			</div>
		</div>

		<?php include(ROOT_PATH . "/templates/footer.php"); ?>

		<script src="./signin.js" async defer></script>
	</body>
</html>