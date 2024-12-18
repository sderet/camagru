<?php
	require_once "../config.php";
	require_once ROOT_PATH . "/helpers/setters.php";
	session_start();
 
	require ROOT_PATH . "/auth/is_logged.php";

    $new_username = '';
	$error_text = '';

	if($_SERVER["REQUEST_METHOD"] == "POST" && !empty(trim($_POST['new_username']))){
        $new_username = trim($_POST['new_username']);

		// Check if all fields are set properly
        if ( !isset($_POST['new_username']) ||
                empty($new_username))
            $error_text .= "All fields are required.<br>";
        
		if (!$error_text) {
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
            }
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