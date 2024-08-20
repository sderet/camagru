<?php
	require_once "../config.php";

	session_start();
 
	// Redirect if logged in
	if(isset($_SESSION["logged"]) && $_SESSION["logged"] === true){
	    header("location: /");
	    exit;
	}

	// Destroy the session if it isn't already logged in, so we can start a session anew later
	session_unset();
	session_destroy();

	$id = "";
	$username = "";
	$password = "";
	$hashed_password = "";

	$error_text = "";

	if($_SERVER["REQUEST_METHOD"] == "POST"){
		$username = trim($_POST['username']);
		$password = trim($_POST['password']);

		$stmt = $mysqli->prepare("SELECT id, username, password FROM users WHERE username = ? OR mail = ?");
		$stmt->bind_param("ss", $username, $username);
		if ($stmt->execute() == false) {
			$error_text = "Something went wrong. Please try again later!<br>";
			$error_text .= $stmt->error;
			die();
		}
		$stmt->store_result();

		if ($stmt->num_rows != 1) {
			$error_text = "Username or password is incorrect.<br>";
		}

		$stmt->bind_result($id, $username, $hashed_password);
		$stmt->fetch();

		if (password_verify($password, $hashed_password)) {
			session_start();

			// Set session
			$_SESSION["logged"] = true;
			$_SESSION["id"] = $id;
			$_SESSION["username"] = $username;
			header("location: /");
		}
		else {
			$error_text = "Username or password is incorrect.<br>";
		}
		$stmt->close();
	}
        //https://www.php.net/manual/en/mysqli.quickstart.prepared-statements.php
        //https://www.tutorialrepublic.com/php-tutorial/php-mysql-login-system.php
        //https://www.codexworld.com/store-retrieve-image-from-database-mysql-php/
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
			<form action="login.php" method="post" class="main-content-container">
                               	<label for="username">Username:</label>
				<input id="username" type="text" name="username" required="true" value="<?php echo $username; ?>" />
                                <label for="password">Password:</label>
				<input id="password" type="password" name="password" required="true" />

				<div class="error-text">
					<?php echo $error_text ?>
				</div>

				<input type="submit" value="Confirm">
			</form>
			<div class="sidebar-container">
				No account?<br/>
                                <a href="/auth/signin.php">Create an account</a>

			</div>
		</div>

		<?php include(ROOT_PATH . "/templates/footer.php"); ?>

		<script src="./login.js" async defer></script>
	</body>
</html>