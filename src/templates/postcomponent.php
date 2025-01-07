<?php
	// THIS COMPONENT REQUIRES THE FOLLOWING:
	// $postID: string - The ID of the post to display
	// $post_content: [] - The content of the post, as obtained from a getter function such as get_post_info_from_id

	require_once ROOT_PATH . "/helpers/getters.php";
?>

<div class="main-content-container">
	<div class="postinfo">
		<div class="username">
				<a href="/profile/<?php echo $post_content["userid"]; ?>" ><?php echo $post_content["username"]; ?></a>
			<span class="posted-at" title="<?php echo $post_content["created_at"]; ?>">
				<?php echo $post_content["created_at"]; ?>
			</span>
		</div>
		<?php if(isset($_SESSION["logged"]) && $_SESSION["logged"] == true) : ?>
			<a class="like_button" onclick="likePost(<?php echo $postID; ?>)" id="like-<?php echo $postID; ?>">
				<?php if(is_already_liked($postID, $_SESSION["id"], $pdo) == true) : ?>
					♥
				<?php else : ?>
					♡
				<?php endif ; ?>
			</a>
		<?php endif ; ?>
		<?php if(isset($_SESSION["logged"]) && $_SESSION["logged"] == true && $post_content["userid"] == $_SESSION["id"]) : ?>
			<a class="delete-button" href="/auth/deletepost.php?postid=<?php echo $postID; ?>">Delete</a>
		<?php endif ; ?>
	</div>
	<?php if (!empty($post_content["content"])) : ?>
		<div class="post-text">
			<?php echo $post_content["content"]; ?>
		</div>
	<?php endif ; ?>
	<hr>
	<img class="post-image" src="/userimg/<?php echo $post_content["image"]; ?>"/>
</div>
<div class="sidebar-container">
	<div class="sidebar-title">
		Comments
	</div>
	<div class="comments">
		<?php if(isset($_SESSION["logged"]) && $_SESSION["logged"] == true) : ?>
			<form action="/post/<?php echo $postID; ?>" method="post" class="new_comment">
				<textarea
						class="comment_input"
						id="comment_content"
						type="text"
						name="comment_content"
						required="true"
						maxlength="999"
						placeholder="Write your comment here!"></textarea>
				<input type="submit" value="Comment">
			</form>
		<?php else : ?>
			<a href="/auth/login?redirect=<?php echo $_SERVER['REQUEST_URI']; ?>">Log in</a> to post your own comment.
		<?php endif; ?>
		<?php 
			$comments = get_comments_from_post($postID, $pdo);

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