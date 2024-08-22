<?php
	require_once "../config.php";
	require_once ROOT_PATH . "/helpers/setters.php";
	session_start();
 
	require ROOT_PATH . "/auth/is_logged.php";


        $json = file_get_contents("php://input"); // json string

        // The following lines are only useful inside the php script
        $image_and_stickers = json_decode($json); // php object
        $image = $image_and_stickers->image;
        $stickers = $image_and_stickers->stickers;
        
        // make image usable as file
        $encodedImage = str_replace('data:image/png;base64,', '', $image);
        $encodedImage = str_replace(' ','+',$encodedImage);
        $decodedImage = base64_decode($encodedImage);

        $imageFile = imagecreatefromstring($decodedImage);

        foreach($stickers as $sticker) {
                $stickerImage = imagecreatefromstring(file_get_contents(ROOT_PATH . "/img/" . $sticker->name));

                list($sizeX, $sizeY) = getimagesize(ROOT_PATH . "/img/" . $sticker->name);

                if (imagecopymerge(
                        $imageFile,
                        $stickerImage,
                        0, 0,
                        $sticker->posX,
                        $sticker->posY,
                        $sizeX,
                        $sizeY,
                        100
                ) == false) {
                        echo json_encode(['error'=>"imagecopymerge failed"]);
                        exit();
                }
        }

	$postid = create_post_with_image($_SESSION["username"], $imageFile, $mysqli);
	if ($postid) {
                echo json_encode([$image_and_stickers, $postid]);
		//header("Location: /post/". $postid);
        }

        exit();
?>