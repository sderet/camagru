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
		<link rel="stylesheet" href="/styles/newpost.css">
	</head>

	<body>
		<header>
			<?php include(ROOT_PATH . "/templates/header.php"); ?>
		</header>

		<div class="overall-container">
			<div class="body-container">
				<div class="main-content-container">

					<section id="using-file" style="display: none;">
						<button id="use-webcam" onclick="useWebcam()">Use webcam</button>
						<input type="file" id="image-file" name="image" accept="image/*" />
					</section>

					<section id="using-webcam">
						<button id="use-file" onclick="useFile()">Use image from device</button>
						<button id="pause" onclick="pauseWebcam()" disabled>Pause</button>
					</section>

					<video class="video" id="webcam" autoplay="true"></video>
					<canvas class="video" id="canvas" class="video"></canvas>

					<button id="post-button" class="post-button" onclick="sendImageToBack()">Post image ></button>
				</div>
				<div class="sidebar-container">
					<div id="previous-images" class="stickers-container">
					</div>
				</div>
			</div>
			<div class="sidebar-stickers-container">
				<div class="stickers-container">
					<img class="sticker" src='./img/42_Logo.svg.png'/>
					<img class="sticker" src='./img/crying.png'/>
					<img class="sticker" src='./img/jamoe.png'/>
					<img class="sticker" src='./img/But_aserua1.png'/>
					<img class="sticker" src='./img/leosword.png'/>
					<img class="sticker" src='./img/1f44d.png'/>
				</div>
			</div>
		</div>

		<?php include(ROOT_PATH . "/templates/footer.php"); ?>

		<script src="/scripts/newpost.js" async defer></script>
	</body>
</html>