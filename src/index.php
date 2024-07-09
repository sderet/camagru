<?php
	require_once "./config.php";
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
		<?php
			require_once "config.php";

			$result = $mysqli->query('USE MYSQL_DATABASE');
			if ($result == false) {
				echo "Failed to use a database";
			}
			else {
				echo "USE MYSQL_DATABASE works!";
			}
			$result = $mysqli->query('CREATE TABLE users (id int, userID int, username varchar(40), salt varchar(10), password varchar(255), confirmed_mail boolean)');
			if ($result == false) {
				echo "Failed to create a table";
			}
			var_dump($result);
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

		<?php include(ROOT_PATH . "/templates/footer.php"); ?>

		<script src="./index.js" async defer></script>
	</body>
</html>