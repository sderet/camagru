<?php
	require_once "../config.php";
	require_once ROOT_PATH . "/helpers/getters.php";
	session_start();

	if (!isset($_GET['userid'])) {
                header("Location: /");
        }

	$userinfo = get_user_info_from_id($_GET['userid'], $pdo);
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
		<?php if ($userinfo) : ?>
			<div class="small-profile">
				<h2><?php echo $userinfo["username"]; ?></h2>
				<?php if (isset($_SESSION["id"]) && $_GET['userid'] == $_SESSION["id"]) : ?>
					<div style="margin-left: 30px;">
						<a href="/likes">Likes</a><br>
						<br>
						<a href="/auth/change_username">Change username</a><br>
						<a href="/auth/change_password">Change password</a><br>
						<a href="/auth/change_mail">Change email address</a><br>
						<a href="/auth/change_mail_preferences">Change email preferences<a>
					</div>
				<?php endif ; ?>
			</div>
		<?php endif ; ?>
		<div class="posts-container">
			<?php 

				$pageindex = 0;
				if (filter_input(INPUT_GET, "page", FILTER_VALIDATE_INT)) {
					$pageindex = $_GET['page'] - 1;
					if ($pageindex < 0)
						$pageindex = 0;
				}

				$posts = get_postids_from_user_slice($_GET['userid'], $pageindex, $pdo);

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