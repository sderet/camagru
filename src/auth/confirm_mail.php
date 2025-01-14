<?php
	require_once "../config.php";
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
				You have been sent an email in order to finish creating your account.
			</div>
			<div class="sidebar-container">
				Already confirmed your email address?<br/>
                                <a href="/auth/login">Log in</a>
			</div>
		</div>

		<?php include(ROOT_PATH . "/templates/footer.php"); ?>
	</body>
</html>