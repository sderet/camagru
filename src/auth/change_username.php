<?php
	require_once "../config.php";
	require_once ROOT_PATH . "/helpers/setters.php";
	require_once ROOT_PATH . "/helpers/getters.php";
	session_start();
 
	require ROOT_PATH . "/auth/is_logged.php";

    $new_username = '';
	$error_text = '';

	if($_SERVER["REQUEST_METHOD"] == "POST" && !empty(trim($_POST['new_username']))){
        $current_password = trim($_POST['current_password']);
        $new_username = trim($_POST['new_username']);

		// Check if all fields are set properly
        if ( !isset($_POST['new_username']) || !isset($_POST['current_password']) ||
                empty($new_username) || empty($current_password))
            $error_text .= "All fields are required.<br>";
        
		if (!$error_text) {
			if (check_correct_password($current_password, $pdo)) {
				$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");

				if ($stmt->execute([$new_username]) == false) {
					$error_text = "Something went wrong. Please try again later!<br>";
					$error_text .= $stmt->error;
					die();
				}

				if ($stmt->rowCount() > 0)
					$error_text .= "An user already exists with this username. Please use a different username.<br>";

				if (!$error_text) {
					if (!change_username($_SESSION["id"], $new_username, $pdo))
						$error_text = "Something went wrong! Please try again later.<br>";
					else
						$_SESSION["username"] = $new_username;
				}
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
			<form action="change_username.php" method="post" class="main-content-container">
                                <label for="current_password">Current password:</label>
				<input id="current_password" type="password" name="current_password" required="true" value="" />
                                <label for="new_username">New username:</label>
				<input id="new_username" type="username" name="new_username" required="true" value="" />

				<div class="error-text">
					<?php echo $error_text ?>
				</div>

				<input type="submit" value="Confirm">
			</form>
		</div>

		<?php include(ROOT_PATH . "/templates/footer.php"); ?>
	</body>
</html>