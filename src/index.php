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
				$pageindex = 0;
				if (filter_input(INPUT_GET, "page", FILTER_VALIDATE_INT)) {
					$pageindex = $_GET['page'] - 1;
					if ($pageindex < 0)
						$pageindex = 0;
				}

				$posts = get_all_postids_slice($pageindex, $pdo);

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
					echo "<span>There are no posts here.</span>";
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