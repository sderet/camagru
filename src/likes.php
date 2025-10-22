<?php
	require_once "config.php";
	require_once ROOT_PATH . "/helpers/getters.php";
	session_start();

	require ROOT_PATH . "/auth/is_logged.php";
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
		<div class="small-profile">
			<h2>Liked posts</h2>
		</div>
		<div class="posts-container">
			<?php 

				$pageindex = 0;
				if (filter_input(INPUT_GET, "page", FILTER_VALIDATE_INT)) {
					$pageindex = $_GET['page'] - 1;
					if ($pageindex < 0)
						$pageindex = 0;
				}

				$posts = get_postids_from_likes_slice($_SESSION["id"], $pageindex, $pdo);

				if ($posts) {
					foreach($posts as $index=>$postID) {
						if ($index == 10)
							break;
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
			<?php if ($posts) : ?>
				<div class="navigation-buttons">
					<button onclick="location.href='/<?php echo $pageindex;?>'"
							<?php if ($pageindex <= 0) echo ' disabled '; ?>>
						Previous page
					</button>
					<button onclick="location.href='/<?php echo $pageindex + 2;?>'"
							<?php if (count($posts) <= 10) echo ' disabled '; ?>>
						Next page
					</button>
				</div>
			<?php endif; ?>
		</div>

		<?php include(ROOT_PATH . "/templates/footer.php"); ?>
	</body>
</html>