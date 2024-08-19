<?php
	require_once "config.php";
	session_start();
 
	// Redirect if not logged in
	if (!isset($_SESSION["logged"]) || $_SESSION["logged"] !== true){
		// Destroy the session if they aren't already logged in, so we can start a session anew later
		session_unset();
		session_destroy();
		header("location: /auth/login.php");
		exit;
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
		<?php
			require_once "config.php";
			require_once "helpers/setters.php";
			
			if($_SERVER["REQUEST_METHOD"] == "POST"){
				$imageCreated = create_post_with_image($_SESSION["username"], $_POST['imageFromCanvas']);
				if ($imageCreated) {
					header("Location: ". $imageCreated);
				}
			}
		?>
		</header>

		<div class="body-container">
			<div class="main-content-container">
				<button id="pause" onclick="pauseWebcam()" disabled></button>
				<button id="save" onClick="setImageFromCanvas()">Save</button>

				<video class="video" id="webcam" autoplay="true"></video>
				<form action="index.php" method="post">
					<input style="display: none;" id="imageFromCanvas" type="text" name="imageFromCanvas" required="" />
					<input type="submit" value="Sauvegarder">
				</form>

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