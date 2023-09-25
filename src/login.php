<?php
	require_once "config.php";
        //https://www.php.net/manual/en/mysqli.quickstart.prepared-statements.php
        //https://www.tutorialrepublic.com/php-tutorial/php-mysql-login-system.php
        //https://www.codexworld.com/store-retrieve-image-from-database-mysql-php/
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
			<form action="login.php" method="post" class="main-content-container">
                               	<label for="username">Username:</label>
				<input id="username" type="text" name="username" />
                                <label for="password">Password:</label>
				<input id="password" type="password" name="username" />
				<input type="submit" value="Confirm">
			</form>
			<div class="sidebar-container">
				No account?<br/>
                                <a href="/signin.php">Create an account</a>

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

		<script src="./login.js" async defer></script>
	</body>
</html>