<?php
        require_once ROOT_PATH . "/helpers/getters.php";

        function change_password($id, $new_password, $mysqli) {
                // Hash the password
                $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);

                // Add the new user in the database
                $stmt = $mysqli->prepare("UPDATE users SET password = ? WHERE id = ?");
                if ($stmt == false)
                        return (false);

                $stmt->bind_param("ss", $hashed_password, $id);
                if ($stmt->execute()) {
                        header("Location: /");
                }
                else
                        return (false);
        }

        // Returns the ID of the created post
        function create_post_with_image($username, $image, $mysqli)
        {
                $dir = '/var/www/html/userimg/';
                $user_info = get_user_info_from_name($username, $mysqli);

                // if dir doesn't exist, create it
                if (!is_dir($dir)) {
                        mkdir($dir, 0777, true);
                }

                $file_name_no_dir = uniqid($user_info["id"]) . ".png";
                $file_name = $dir . $file_name_no_dir;

                //file_put_contents($file_name, $image);
                if (imagepng($image, $file_name) == false)
                        return (false);

                $stmt = $mysqli->prepare("INSERT INTO posts (userID, image) VALUES (?, ?)");
                $stmt->bind_param("ss", $user_info["id"], $file_name_no_dir);
                
                if ($stmt->execute() == false)
                        return (false);

                $postid = $stmt->insert_id;

                $stmt->close();

                return ($postid);
        }

        function create_comment($postID, $content, $userID, $mysqli) {

                $stmt = $mysqli->prepare("INSERT INTO comments (postID, userID, content) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $postID, $userID, $content);
                
                if ($stmt->execute() == false)
                        return (false);

                $stmt->close();

                return (true);

        }
?>