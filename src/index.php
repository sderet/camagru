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
        <header>
            <?php include(ROOT_PATH . "/templates/header.php"); ?>
        </header>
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
					echo "There are no posts here.";
				}
			?>
		</div>

		<?php include(ROOT_PATH . "/templates/footer.php"); ?>
	</body>
</html>