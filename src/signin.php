<?php
	require_once "config.php";

	$username = "";
	$password = "";
	$mail = "";

	$error_text = "";

	if($_SERVER["REQUEST_METHOD"] == "POST"){
		$username = trim($_POST['username']);
		$mail = trim($_POST['mail']);
		$password = trim($_POST['password']);
		$confirmpassword = trim($_POST['confirmpassword']);

		//echo $username;
		//echo $mail;
		//echo $password;
		//echo $confirmpassword;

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
				$hashed_password = password_hash($password, PASSWORD_DEFAULT);

				// Add the new user in the database
				$stmt = $mysqli->prepare("INSERT INTO users (username, mail, password, confirmed_mail) VALUES (?, ?, ?, 0)");
				if ($stmt == false) {
					$error_text = "Something went wrong. Please try again later!<br>";
					$error_text .= $stmt->error;
					die();
				}
				$stmt->bind_param("sss", $username, $mail, $hashed_password);
				if ($stmt->execute())
					header("Location: confirm_mail_step1.html");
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
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<title>Camagru!</title>
		<meta name="description" content="Make and share images!">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<link rel="stylesheet" href="./style.css">
	</head>


	<body>
		<header>
			<h1 class="title">
				CAMAGRU!
			</h1>
		</header>

		<div class="body-container">
			<form action="signin.php" method="post" class="main-content-container login-form">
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
                                <a href="/login.php">Log in</a>

			</div>
		</div>

		<footer>
			<div>
				This website was made by Sacha DERET using primitive web tools.
				Do not redistribute content from this website without authorization.
			</div>
			<div>
				©Sachadow 2023
			</div>
		</footer>

		<script src="./signin.js" async defer></script>
	</body>
</html>