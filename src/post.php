<?php
	require_once "config.php";
	require_once ROOT_PATH . "/helpers/getters.php";
	session_start();

    $image = '';

    if (isset($_GET['postid'])) {
        $image = get_post_from_id($_GET['postid'], $mysqli);

        if ($image == false)
            header("Location: /");

		$comment_content = '';		
		if($_SERVER["REQUEST_METHOD"] == "POST"){
			require "auth/is_logged.php";

			require_once ROOT_PATH . "/helpers/setters.php";

			$comment_content = trim($_POST['comment_content']);

			// Check if there is some content to the comment are set properly
			if ( !isset($_POST['comment_content']) || empty($comment_content))
				exit();

			create_comment($_GET['postid'], $comment_content, $_SESSION["id"], $mysqli);
		}
		
    } else {
        header("Location: /");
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
				<img class="post-image" src="/userimg/<?php echo $image; ?>"/>
			</div>
			<div class="sidebar-container">
				<div class="sidebar-title">
					Comments
				</div>
				<div class="comments">
					<?php if(isset($_SESSION["logged"]) && $_SESSION["logged"] == true) : ?>
						<form action="/post/<?php echo $_GET['postid']; ?>" method="post" class="new_comment">
							<textarea
									class="comment_input"
									id="comment_content"
									type="text"
									name="comment_content"
									required="true"
									placeholder="Write your comment here!"></textarea>
							<input type="submit" value="Comment">
						</form>
					<?php else : ?>
						<a href="/auth/login">Log in</a> to post your own comment.
					<?php endif; ?>
					<?php 
						$comments = get_comments_from_post($_GET['postid'], $mysqli);

						if ($comments) {
							foreach($comments as $comment) {
								include(ROOT_PATH . "/templates/comment.php");
							}
						}
						else {
							echo "There are no comments here. Be the first!";
						}
					?>
				</div>
			</div>
		</div>

		<?php include(ROOT_PATH . "/templates/footer.php"); ?>
	</body>
</html>