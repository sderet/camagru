<?php
	require_once "config.php";
	require_once ROOT_PATH . "/helpers/getters.php";
	session_start();
?>

<!DOCTYPE html>
<html>
	<head>
		<?php include(ROOT_PATH . "/templates/head.php"); ?>
		<link rel="stylesheet" href="/styles/post.css">
	</head>


	<body>
		<script>0</script>
        <header>
            <?php include(ROOT_PATH . "/templates/header.php"); ?>
        </header>
		<div class="create-post-button-container">
			<?php if(isset($_SESSION["logged"]) && $_SESSION["logged"] == true) : ?>
				<a class="button" href="/newpost">Create your own post</a>
			<?php else : ?>
				<span><a href="/auth/login">Log in</a> to create you own post.</span>
			<?php endif; ?>
		</div>
		<div class="posts-container">
			<?php 
				$posts = get_all_postids($pdo);

				if ($posts) {
					foreach($posts as $postID) {
                                                $post_content = get_post_info_from_id($postID, $pdo);

						echo '<div class="body-container">';

                                                if (!$post_content)
                                                        echo "There was an error retrieving this post. Oops!";
                                                else
						        include(ROOT_PATH . "/templates/postcomponent.php");
						
						echo '</div>';
					}
				}
				else {
					echo "<span>There are no posts here.</span>";
				}
			?>
		</div>

		<?php include(ROOT_PATH . "/templates/footer.php"); ?>
	</body>
</html>