<?php
	require_once "../config.php";
	require_once ROOT_PATH . "/helpers/setters.php";
	session_start();
 
	// Redirect if logged in
	if(isset($_SESSION["logged"]) && $_SESSION["logged"] === true){
	    header("location: /auth/change_password");
	    exit;
	}

	// Destroy the session if it isn't already logged in, so we can start a session anew later
	session_unset();
	session_destroy();

        $new_password = '';
        $error_text = '';
        $confirmpassword = '';
        $error_text = '';
        $id_error = false;
        $id = '';

        if (isset($_GET['id'])) {
                $mail_id = $_GET['id'];

                $stmt = $pdo->prepare("SELECT id FROM users WHERE confirmed_mail = 1 AND mail_confirm_id = ?");

                if ($stmt->execute([$mail_id]) == false) {
                        $error_text = "Something went wrong. Please try again later!<br>";
                        $error_text .= $stmt->error;
                }
                else if ($stmt->rowCount() != 1) {
                        $error_text = "The ID provided was incorrect, or your email address has not already been confirmed yet.<br>Haven't received your confirmation mail? <a href='/auth/reset_password_mail'>Get a new confirmation email.</a><br>";
                        $id_error = true;
                }
                else if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty(trim($_POST['new_password'])) && !empty(trim($_POST['confirmpassword']))) {
                        [$id] = $stmt->fetch();

                        $new_password = trim($_POST['new_password']);
                        $confirmpassword = trim($_POST['confirmpassword']);
        
                        // Check if all fields are set properly
                        if ( !isset($_POST['new_password'], $_POST['confirmpassword']) ||
                                        empty($new_password) || empty($confirmpassword))
                                $error_text .= "All fields are required.<br>";
                        else {
                                if (strlen($new_password) < 8)
                                        $error_text = "Password should be at least 8 characters long.<br>";
                                else if ($new_password != $confirmpassword)
                                        $error_text .= "Password doesn't match with your confirmation password.<br>";
                                else if (!change_password($id, $new_password, $pdo))
                                        $error_text = "Something went wrong! Please try again later.<br>";
                        }
                }
        }
        else
                header("location: /auth/login");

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
			<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post" class="main-content-container">
                                <label for="new_password">New password:</label>
				<input id="new_password" type="password" name="new_password" required="true" value="" />
                                <label for="confirmpassword">Confirm new password:</label>
				<input id="confirmpassword" type="password" name="confirmpassword" required="" />

				<div class="error-text">
					<?php echo $error_text ?>
				</div>

				<input type="submit" value="Confirm" <?php if ($id_error) echo "disabled"; ?>>
			</form>
		</div>

		<?php include(ROOT_PATH . "/templates/footer.php"); ?>
	</body>
</html>