<?php
	require_once "config.php";
	require_once ROOT_PATH . "/helpers/setters.php";
	session_start();
 
	require ROOT_PATH . "/auth/is_logged.php";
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
				<button id="" onclick="sendImageToBack()">Post image</button>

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

		<script src="/scripts/newpost.js" async defer></script>
	</body>
</html>