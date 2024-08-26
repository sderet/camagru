<?php
	require_once "../config.php";

        $success_text = "<span>Your email address has been confirmed. You may now <a href=\"/auth/login\">log in</a>.</span>";

        if (isset($_GET['id'])) {
                $mail_id = $_GET['id'];

                $stmt = $mysqli->prepare("UPDATE users SET confirmed_mail = 1 WHERE mail_confirm_id = ?");
                $stmt->bind_param("s", $mail_id);
                if ($stmt->execute() == false) {
                        $main_text = "Something went wrong. Please try again later!<br>";
                        $main_text .= $stmt->error;
                }
                else {
                        $stmt->store_result();
                        if ($stmt->affected_rows != 1)
                                $main_text = "The ID provided was incorrect, or your email address has already been confirmed.";
                        else
                                $main_text = $success_text;
                }
        } else {
                $main_text = "No ID was provided. Did you use the right link?";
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
                                <?php echo $main_text; ?>
			</div>
		</div>

		<?php include(ROOT_PATH . "/templates/footer.php"); ?>
	</body>
</html>