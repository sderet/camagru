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
		<?php
			//These are the defined authentication environment in the db service

			$servername = "127.0.0.1";

			// The MySQL service named in the docker-compose.yml.
			$database = 'db';

			// Database use name
			$user = 'MYSQL_USER';

			//database user password
			$pass = 'MYSQL_PASSWORD';

			// check the MySQL connection status
			$mysqli = new mysqli($database, $user, $pass);
			if ($mysqli->connect_error) {
				die("Connection failed: " . $mysqli->connect_error);
			} else {
				echo "Connected to MySQL server successfully!";
			}

			$result = $mysqli->query('USE MYSQL_DATABASE');
			if ($result == false) {
				echo "Failed to use a database";
			}
			else {
				echo "USE MYSQL_DATABASE works!";
			}
			$result = $mysqli->query('CREATE TABLE users (userID int, username varchar(40), salt varchar(10), password varchar(255))');
			if ($result == false) {
				echo "Failed to create a table";
			}
			//var_dump($result);
		?>
		</header>

		<div class="body-container">
			<div class="main-content-container">
				<button id="pause" onclick="pauseWebcam()" disabled></button>

				<video class="video" id="webcam" autoplay="true"></video>

				<!-- <button onclick="capture()">capture</button> -->
				<!-- <button onclick="drawImage('./img/But_aserua1.webp')">draw image</button> -->

				<canvas id="canvas" class="video"></canvas>
			</div>
			<div class="sidebar-container">
				first sidebar div
				<div class="stickers-container">
					<img class="sticker" src='./img/But_aserua1.webp' style="cursor:grab"/>
					<img class="sticker" src='./img/leosword.png' style="cursor:grab"/>
					<img class="sticker" src='./img/But_aserua1.webp' style="cursor:grab"/>
					<img class="sticker" src='./img/But_aserua1.webp' style="cursor:grab"/>
				</div>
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

		<script src="./script.js" async defer></script>
	</body>
</html>