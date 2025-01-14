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
        $imageWidth = imagesx($imageFile);
        $imageHeight = imagesy($imageFile);

        imagealphablending($imageFile, true);
        imagesavealpha($imageFile, true);


        foreach($stickers as $sticker) {
                $stickerImage = imagecreatefromstring(file_get_contents(ROOT_PATH . "/img/" . $sticker->name));

                if (imagecopy(
                        $imageFile,
                        $stickerImage,
                        $sticker->posX, $sticker->posY,
                        0, 0,
                        $sticker->width,
                        $sticker->height
                ) == false) {
                        echo json_encode(['error'=>"imagecopymerge failed"]);
                        exit();
                }
        }

	$postid = create_post_with_image($_SESSION["username"], $imageFile, $pdo);
	if ($postid) {
                echo json_encode(['start'=>$image_and_stickers, 'post'=>$postid]);
		//header("Location: /post/". $postid);
        }

        exit();
?>