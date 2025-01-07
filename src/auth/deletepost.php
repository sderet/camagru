<?php
	require_once "../config.php";
	require_once ROOT_PATH . "/helpers/setters.php";
	require_once ROOT_PATH . "/helpers/getters.php";
	session_start();
 
	require ROOT_PATH . "/auth/is_logged.php";

	$error_text = '';

	if (!isset($_GET["postid"])) {
		header("Location: /");
	}
	if($_SERVER["REQUEST_METHOD"] == "POST"){
        $current_password = trim($_POST['current_password']);

		// Check if all fields are set properly
        if ( !isset($_POST['current_password']) ||
                empty($current_password))
            $error_text .= "A password is required.<br>";
        
		if (!$error_text) {
			if (check_correct_password($current_password, $pdo)) {

                $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ? AND userID = ?");
                if ($stmt == false) {
                    $error_text = "Something went wrong. Please try again later!<br>";
                    $error_text .= $stmt->error;
                    die();
                }

				if (!$stmt->execute([$_GET["postid"], $_SESSION["id"]])) {
                    $error_text = "Something went wrong. Please try again later!<br>";
                    $error_text .= $stmt->error;
                }
                else
                    header("Location: /");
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
			<form action="deletepost.php?postid=<?php echo $_GET['postid']; ?>" method="post" class="main-content-container">
            <h3>Are you sure you want to delete this post?</h3>
                    <label for="current_password">Current password:</label>
				<input id="current_password" type="password" name="current_password" required="true" value="" />

				<div class="error-text">
					<?php echo $error_text ?>
				</div>

				<input type="submit" value="Confirm">
			</form>
		</div>

		<?php include(ROOT_PATH . "/templates/footer.php"); ?>
	</body>
</html>