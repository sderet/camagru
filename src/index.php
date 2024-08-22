<?php
	require_once "config.php";
	require_once ROOT_PATH . "/helpers/setters.php";
	session_start();
 
	require "auth/is_logged.php";

	if($_SERVER["REQUEST_METHOD"] == "POST"){
		$postid = create_post_with_image($_SESSION["username"], $_POST['imageFromCanvas'], $mysqli);
		if ($postid) {
			header("Location: post/". $postid);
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
			<div class="main-content-container">
				<button id="pause" onclick="pauseWebcam()" disabled></button>
				<form style="display: none" action="index.php" method="post">
					<input style="display: none;" id="imageFromCanvas" type="text" name="imageFromCanvas" required="" />
					<input type="submit" onSubmit="setImageFromCanvas()" value="Sauvegarder">
				</form>
				<button id="" onclick="sendImageToBack()">Sauvegarder</button>

				<video class="video" id="webcam" autoplay="true"></video>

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