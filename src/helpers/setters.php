<?php 
        require_once("config.php");
        require_once("helpers/getters.php");

        function create_post_with_image($username, $baseURL, $mysqli)
        {
                $dir = '/var/www/html/userimg/';
                $user_info = get_user_info_from_name($username, $mysqli);

                // if dir doesn't exist, create it
                if (!is_dir($dir)) {
                        mkdir($dir, 0777, true);
                }

                $file_name_no_dir = uniqid($user_info["id"]) . ".png";
                $file_name = $dir . $file_name_no_dir;

                // make image usable as file
                $encodedImage = str_replace('data:image/png;base64,', '', $baseURL);
                $encodedImage = str_replace(' ','+',$encodedImage);
                $image = base64_decode($encodedImage);

                file_put_contents($file_name, $image);

                $stmt = $mysqli->prepare("INSERT INTO posts (userID, image) VALUES (?, ?)");
                $stmt->bind_param("ss", $user_info["id"], $file_name);
                
                if ($stmt->execute() == false)
                        return (false);
                $stmt->close();

                return ($file_name_no_dir);
        }
?>