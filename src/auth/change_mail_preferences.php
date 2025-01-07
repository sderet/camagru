<?php
	require_once "../config.php";
	require_once ROOT_PATH . "/helpers/setters.php";
	require_once ROOT_PATH . "/helpers/getters.php";
	session_start();
 
	require ROOT_PATH . "/auth/is_logged.php";

    $mail_from_comments = '';
	$error_text = '';

	if($_SERVER["REQUEST_METHOD"] == "POST"){
        $current_password = trim($_POST['current_password']);

        if (isset($_POST['mail_from_comments']))
            $mail_from_comments = 1;
        else
            $mail_from_comments = 0;

		// Check if all fields are set properly
        if ( !isset($_POST['current_password']) ||
                empty($current_password))
            $error_text .= "A password is required.<br>";
        
		if (!$error_text) {
			if (check_correct_password($current_password, $pdo)) {

                $stmt = $pdo->prepare("UPDATE users SET mail_from_comments = ? WHERE id = ?");
                if ($stmt == false) {
                    $error_text = "Something went wrong. Please try again later!<br>";
                    $error_text .= $stmt->error;
                    die();
                }

				if (!$stmt->execute([$mail_from_comments, $_SESSION["id"]])) {
                    $error_text = "Something went wrong. Please try again later!<br>";
                    $error_text .= $stmt->error;
                }
			}
			else
				$error_text = "Current password is incorrect.<br>";
		}
    }

    $stmt = $pdo->prepare("SELECT mail_from_comments FROM users WHERE id = ?");

    if ($stmt->execute([$_SESSION['id']]) == false) {
        $error_text = "Something went wrong. Please try again later!<br>";
        $error_text .= $stmt->error;
        die();
    }

    if ($stmt->rowCount() != 1)
        $error_text = "Something went wrong. Please try again later!<br>";

	[$current_mail_from_comments] = $stmt->fetch();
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
			<form action="change_mail_preferences.php" method="post" class="main-content-container">
                    <label for="current_password">Current password:</label>
				<input id="current_password" type="password" name="current_password" required="true" value="" />

                    <label for="mail_from_comments">Receive a mail when someone leaves a comment on your post:</label>
                <input id="mail_from_comments" name="mail_from_comments" type="checkbox" <?php if ($current_mail_from_comments) echo "checked" ?>>

				<input type="submit" value="Confirm">
			</form>
		</div>

		<?php include(ROOT_PATH . "/templates/footer.php"); ?>
	</body>
</html>