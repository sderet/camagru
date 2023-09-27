<?php
	require_once "config.php";

	$username = "";
	$password = "";
	$mail = "";

	$error_text = "";

	if($_SERVER["REQUEST_METHOD"] == "POST"){
	        if ( !isset($_POST['username'], $_POST['mail'], $_POST['password'], $_POST['confirmpassword']) ) {
	        	// Could not get the data that should have been sent.
			$error_text = 'All fields are required.';
	        	exit;
	        }

		$username = trim($_POST['username']);
		$mail = $_POST['mail'];
		$password = $_POST['password'];

	        // Find if there are any users with this username or mail
	        $stmt = $mysqli->prepare("SELECT id FROM users WHERE username = ? OR mail = ?");
	            
	        $stmt->bind_param("ss", $_POST['username'], $_POST['mail']);

	        $stmt->store_result();

		if (empty($_POST['username']) || empty($_POST['mail']) || empty($_POST['password'] || empty($_POST['confirmpassword']))) {
			$username = "wowie!";
		}
		else {
			$error_text = 'All fields are required.';
	        	exit;
		}
		if ($stmt->num_rows == 0) {
			//header('Location: login.php');
			//$username = "this works methinks";
		}
		else {
			$error_text = 'User already exists with this username or email address. Please use a different username or email address!';
	        	exit;
		}

	        $stmt->close();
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
				<input id="mail" type="mail" name="mail" required="" />
                                <label for="password">Password:</label>
				<input id="password" type="password" name="password" required="" />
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