<?php
	require_once "../config.php";
	require_once ROOT_PATH . "/helpers/setters.php";
	require_once ROOT_PATH . "/helpers/getters.php";
	session_start();
 
	require ROOT_PATH . "/auth/is_logged.php";

    $new_password = '';
	$error_text = '';
	$confirmpassword = '';

	if($_SERVER["REQUEST_METHOD"] == "POST" && !empty(trim($_POST['new_password']))){
        $current_password = trim($_POST['current_password']);
        $new_password = trim($_POST['new_password']);
		$confirmpassword = trim($_POST['confirmpassword']);

		// Check if all fields are set properly
		if ( !isset($_POST['current_password'], $_POST['new_password'], $_POST['confirmpassword']) ||
				empty($current_password) || empty($new_password) || empty($confirmpassword))
			$error_text .= "All fields are required.<br>";
		else {
			if (check_correct_password($current_password, $pdo)) {
				if (strlen($new_password) < 8)
					$error_text = "Password should be at least 8 characters long.<br>";
				else if (!change_password($_SESSION["id"], $new_password, $pdo))
					$error_text = "Something went wrong! Please try again later.<br>";
			}
			else
				$error_text = "Current password is incorrect.<br>";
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
			<form action="change_password.php" method="post" class="main-content-container">
                                <label for="current_password">Current password:</label>
				<input id="current_password" type="password" name="current_password" required="true" value="" />
                                <label for="new_password">New password:</label>
				<input id="new_password" type="password" name="new_password" required="true" value="" />
                                <label for="confirmpassword">Confirm new password:</label>
				<input id="confirmpassword" type="password" name="confirmpassword" required="" />

				<div class="error-text">
					<?php echo $error_text ?>
				</div>

				<input type="submit" value="Confirm">
			</form>
		</div>

		<?php include(ROOT_PATH . "/templates/footer.php"); ?>
	</body>
</html>