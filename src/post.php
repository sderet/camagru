<?php
	require_once "config.php";
	require_once ROOT_PATH . "/helpers/getters.php";

    $image = '';

    if (isset($_GET['img'])) {
        $image = get_post_from_id($_GET['img'], $mysqli);

        if ($image == false)
            header("Location: /");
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
				Sidebar :3
			</div>
		</div>

		<?php include(ROOT_PATH . "/templates/footer.php"); ?>
	</body>
</html>