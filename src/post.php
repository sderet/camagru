<?php
	require_once "config.php";
	require_once ROOT_PATH . "/helpers/getters.php";
	session_start();

	if (!isset($_GET["postid"])) {
		header("Location: /");
	}
	else {
		$postID = $_GET["postid"];

		$post_content = get_post_info_from_id($postID, $pdo);

		if ($post_content == false)
			header("Location: /");

		$comment_content = '';
		if($_SERVER["REQUEST_METHOD"] == "POST"){
			require ROOT_PATH . "/auth/is_logged.php";

			require_once ROOT_PATH . "/helpers/setters.php";

			$comment_content = trim($_POST['comment_content']);

			// Check if there is some content to the comment
			if (!isset($_POST['comment_content']) || empty($comment_content))
				exit();

			create_comment($postID, $comment_content, $_SESSION["id"], $pdo);
			header("Location: /post/" . $postID);
		}
	}
?>

<!DOCTYPE html>
<html>
	<head>
		<?php include(ROOT_PATH . "/templates/head.php"); ?>
		<link rel="stylesheet" href="/styles/post.css">
	</head>

	<body>
        <header>
            <?php include(ROOT_PATH . "/templates/header.php"); ?>
        </header>

		<div class="body-container">
			<?php include(ROOT_PATH . "/templates/postcomponent.php"); ?>
		</div>

		<?php include(ROOT_PATH . "/templates/footer.php"); ?>
	</body>
</html>