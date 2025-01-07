<?php
        require_once ROOT_PATH . "/helpers/getters.php";

        function change_password($id, $new_password, $pdo) {
                // Hash the password
                $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);

                // Add the new user in the database
                $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                if ($stmt == false)
                        return (false);

                if ($stmt->execute([$hashed_password, $id])) {
                        header("Location: /");
                }
                else
                        return (false);
        }

        function change_username($id, $new_username, $pdo) {
                // Add the new user in the database
                $stmt = $pdo->prepare("UPDATE users SET username = ? WHERE id = ?");
                if ($stmt == false)
                        return (false);

                if ($stmt->execute([$new_username, $id])) {
                        header("Location: /");
                }
                else
                        return (false);
        }

        function change_mail($id, $new_mail, $pdo) {
                // Add the new user in the database
                $stmt = $pdo->prepare("UPDATE users SET mail = ? WHERE id = ?");
                if ($stmt == false)
                        return (false);

                if ($stmt->execute([$new_mail, $id])) {
                        header("Location: /");
                }
                else
                        return (false);
        }

        // Returns the ID of the created post
        function create_post_with_image($username, $image, $pdo)
        {
                $dir = '/var/www/html/userimg/';
                $user_info = get_user_info_from_name($username, $pdo);

                // if dir doesn't exist, create it
                if (!is_dir($dir)) {
                        mkdir($dir, 0777, true);
                }

                $file_name_no_dir = uniqid($user_info["id"]) . ".png";
                $file_name = $dir . $file_name_no_dir;

                //file_put_contents($file_name, $image);
                if (imagepng($image, $file_name) == false)
                        return (false);

                $stmt = $pdo->prepare("INSERT INTO posts (userID, image) VALUES (?, ?)");
                
                if ($stmt->execute([$user_info["id"], $file_name_no_dir]) == false)
                        return (false);

                $postid = $pdo->lastInsertId();

                return ($postid);
        }

        function create_comment($postID, $content, $userID, $pdo) {

                $stmt = $pdo->prepare("INSERT INTO comments (postID, userID, content) VALUES (?, ?, ?)");
                
                if ($stmt->execute([$postID, $userID, $content]) == false)
                        return (false);

                $to = get_user_info_from_id(get_post_info_from_id($postID, $pdo)['userid'], $pdo);

                if ($to && $to['mail_from_comments']) {
                        require_once ROOT_PATH . "/api/mail.php";
                        sendCommentMail($_SESSION['username'], $to['mail'], $postID);
                }
                else if (!$to)
                        return (false);

                return (true);

        }

        function like_post($postID, $userID, $pdo) {
                $is_liked = is_already_liked($postID, $userID, $pdo);
                
                if ($is_liked == true)
                        $stmt = $pdo->prepare("DELETE FROM likes WHERE likes.postID = ? AND likes.userID = ?");
                else
                        $stmt = $pdo->prepare("INSERT INTO likes (postID, userID) VALUES (?, ?)");

                if ($stmt->execute([$postID, $userID]) == false)
                        return (false);

                return (true);
        }
?>