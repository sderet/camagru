<?php
	require_once "config.php";
	require_once ROOT_PATH . "/helpers/getters.php";
	session_start();

	$image_info = false;

	if (isset($_GET['postid'])) {
	        $image_info = get_post_info_from_id($_GET['postid'], $mysqli);

        if ($image_info == false)
		header("Location: /");

	$comment_content = '';		
	if($_SERVER["REQUEST_METHOD"] == "POST"){
		require ROOT_PATH . "/auth/is_logged.php";

		require_once ROOT_PATH . "/helpers/setters.php";

		$comment_content = trim($_POST['comment_content']);

		// Check if there is some content to the comment
		if (!isset($_POST['comment_content']) || empty($comment_content))
			exit();

		create_comment($_GET['postid'], $comment_content, $_SESSION["id"], $mysqli);
		header("Location: /post/" . $_GET['postid']);
	}
		
    } else {
        header("Location: /");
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
			<div class="main-content-container">
    				<div class="username">
				    	<?php echo $image_info["username"]; ?>
					<span class="posted-at">
						<?php echo $image_info["created_at"]; ?>
					</span>
				</div>
				<?php if (!empty($image_info["content"])) : ?>
	    				<div class="post-text">
						<?php echo $image_info["content"]; ?>
					</div>
				<?php endif ; ?>
				<hr>
				<img class="post-image" src="/userimg/<?php echo $image_info["image"]; ?>"/>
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
						<a href="/auth/login?redirect=<?php echo $_SERVER['REQUEST_URI']; ?>">Log in</a> to post your own comment.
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