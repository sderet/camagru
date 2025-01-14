<?php
	require_once "../config.php";
	require_once ROOT_PATH . "/helpers/setters.php";
	session_start();
 
	require ROOT_PATH . "/auth/is_logged.php";

    $json = file_get_contents("php://input"); // json string

    $id = json_decode($json); // php object

    $postid = $id->postID;

    $result = like_post($postid, $_SESSION["id"], $pdo);

    echo json_encode(['res'=>$result]);

    exit();
?>