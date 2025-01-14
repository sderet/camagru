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
	$confirmed_mail = 0;

	$error_text = "";

	if($_SERVER["REQUEST_METHOD"] == "POST"){
		$username = trim($_POST['username']);
		$password = trim($_POST['password']);

		$stmt = $pdo->prepare("SELECT id, username, password, confirmed_mail FROM users WHERE username = ? OR mail = ?");

		if ($stmt->execute([$username, $username]) == false) {
			$error_text = "Something went wrong. Please try again later!<br>";
			$error_text .= $stmt->error;
			die();
		}

		if ($stmt->rowCount() != 1) {
			$error_text = "Username or password is incorrect.<br>";
		}
		else {
			[$id, $username, $hashed_password, $confirmed_mail] = $stmt->fetch();

			if ($confirmed_mail !== 1) {
				$error_text = "Please confirm your email address.<br>Haven't received your confirmation mail? <a href='/auth/new_confirm_mail'>Get a new confirmation email.</a><br>";
			}
			else if (password_verify($password, $hashed_password)) {
				session_start();

				// Set session
				$_SESSION["logged"] = true;
				$_SESSION["id"] = $id;
				$_SESSION["username"] = $username;

				if (isset($_GET['redirect']))
					header("location: " . $_GET['redirect']);
				else
					header("location: /");
			}
			else {
				$error_text = "Username or password is incorrect.<br>";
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
			<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post" class="main-content-container">
                               	<label for="username">Username:</label>
				<input id="username" type="text" name="username" required="true" value="<?php echo $username; ?>" />
                                <label for="password">Password:</label>
				<input id="password" type="password" name="password" required="true" />

				<div class="error-text">
					<?php echo $error_text ?>
				</div>

				<input type="submit" value="Confirm">
				<div class="lowkey-text">
					Forgot your credentials? <i><a href="/auth/reset_password_mail">Reset your password.</a></i>
				</div>
			</form>

			<div class="sidebar-container">
				No account?<br/>
                                <a href="/auth/signin">Create an account</a>

			</div>
		</div>

		<?php include(ROOT_PATH . "/templates/footer.php"); ?>
	</body>
</html>