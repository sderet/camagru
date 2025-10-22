<?php
        function check_correct_password($password, $pdo) {
                $db_password = '';

		$stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");

                if ($stmt->execute([$_SESSION["id"]]) == false)
                        return (false);
		if ($stmt->rowCount() != 1)
                        return (false);

		[$db_password] = $stmt->fetch();

                if (password_verify($password, $db_password))
                        return (true);
                return (false);
        }

        function get_user_info_from_name($username, $pdo) {
                $id = '';
                $mail = '';

                $stmt = $pdo->prepare("SELECT id, mail FROM users WHERE username = ?");
                if ($stmt->execute([$username]) == false) 
                        return (false);

		if ($stmt->rowCount() != 1)
                        return (false);

		[$id, $mail] = $stmt->fetch();

                return ([
                        "id" => $id,
                        "username" => $username,
                        "mail" => $mail
                ]);
        }
        
        function get_user_info_from_id($id, $pdo) {
                $username = '';
                $mail = '';
                $mail_from_comments = false;

                $stmt = $pdo->prepare("SELECT username, mail, mail_from_comments FROM users WHERE id = ?");
                if ($stmt->execute([$id]) == false) 
                        return (false);

		if ($stmt->rowCount() != 1)
                        return (false);

		[$username, $mail, $mail_from_comments] = $stmt->fetch();

                return ([
                        "id" => $id,
                        "username" => $username,
                        "mail" => $mail,
                        "mail_from_comments" => $mail_from_comments
                ]);
        }

        function get_all_postids($pdo) {
                $stmt = $pdo->prepare(
                        "SELECT posts.id
                        FROM posts ORDER BY created_at DESC
                ");

                if ($stmt->execute() == false)
                        return (false);

		if ($stmt->rowCount() < 1)
                        return (false);

                $postIDs = [];
                $postID = '';

                while ([$postID] = $stmt->fetch())
                        array_push($postIDs, $postID);

                return ($postIDs);
        }

        function get_all_postids_slice($index, $pdo) {

                $stmt = $pdo->prepare(
                        "SELECT posts.id
                        FROM posts
                        ORDER BY created_at DESC
                        LIMIT ?, 10
                ");

                if ($stmt->execute([$index * 10]) == false)
                        return (false);

		if ($stmt->rowCount() < 1)
                        return (false);

                $postIDs = [];
                $postID = '';

                while ([$postID] = $stmt->fetch())
                        array_push($postIDs, $postID);

                return ($postIDs);
        }

        function get_postids_from_user($userID, $pdo) {
                $stmt = $pdo->prepare(
                        "SELECT posts.id
                        FROM posts
                        WHERE posts.userID = ?
                        ORDER BY created_at DESC
                ");

                if ($stmt->execute([$userID]) == false)
                        return (false);

		if ($stmt->rowCount() < 1)
                        return (false);

                $postIDs = [];
                $postID = '';

                while ([$postID] = $stmt->fetch())
                        array_push($postIDs, $postID);

                return ($postIDs);
        }

        function get_postids_from_user_slice($userID, $index, $pdo) {
                $stmt = $pdo->prepare(
                        "SELECT posts.id
                        FROM posts
                        WHERE posts.userID = ?
                        ORDER BY created_at DESC
                        LIMIT ?, 10
                ");

                if ($stmt->execute([$userID, $index * 10]) == false)
                        return (false);

		if ($stmt->rowCount() < 1)
                        return (false);

                $postIDs = [];
                $postID = '';

                while ([$postID] = $stmt->fetch())
                        array_push($postIDs, $postID);

                return ($postIDs);
        }

        function get_postids_from_likes_slice($userID, $index, $pdo) {
                $stmt = $pdo->prepare(
                        "SELECT posts.id
                        FROM posts
                        INNER JOIN likes ON posts.id = likes.postID
                        WHERE likes.userID = ?
                        ORDER BY created_at DESC
                        LIMIT ?, 10
                ");

                if ($stmt->execute([$userID, $index * 10]) == false)
                        return (false);

		if ($stmt->rowCount() < 1)
                        return (false);

                $postIDs = [];
                $postID = '';

                while ([$postID] = $stmt->fetch())
                        array_push($postIDs, $postID);

                return ($postIDs);
        }

        function get_post_info_from_id($postid, $pdo) {
                $image = '';
                $username = '';
                $userid = '';
                $content = '';
                $created_at = '';

                $stmt = $pdo->prepare(
                        "SELECT posts.image, users.username, users.id, posts.content, posts.created_at
                        FROM posts
                        INNER JOIN users ON posts.userID = users.id
                        WHERE posts.id = ?
                        ORDER BY posts.created_at DESC
                ");

                if ($stmt->execute([$postid]) == false)
                        return (false);

		if ($stmt->rowCount() != 1)
                        return (false);

		[$image, $username, $userid, $content, $created_at] = $stmt->fetch();

                return ([
                        "image" => $image,
                        "username" => $username,
                        "userid" => $userid,
                        "content" => $content,
                        "created_at" => $created_at
                ]);
        }

        function get_comments_from_post($postid, $pdo) {
                $stmt = $pdo->prepare(
                        "SELECT comments.userID, users.username, comments.created_at, comments.content
                        FROM comments
                        INNER JOIN users ON comments.userID = users.id
                        WHERE comments.postID = ? ORDER BY created_at DESC
                ");

                if ($stmt->execute([$postid]) == false)
                        return (false);

		if ($stmt->rowCount() < 1)
                        return (false);

                $comments = [];

		while ([$userID, $username, $date, $text] = $stmt->fetch())
                        array_push($comments, ["userID" => $userID, "username" => $username, "date" => $date, "content" => $text]);

                return ($comments);
        }

        function is_already_liked($postid, $userid, $pdo) {
                $stmt = $pdo->prepare("SELECT likes.userID FROM likes WHERE likes.postID = ? AND likes.userID = ?");

                if ($stmt->execute([$postid, $userid]) == false)
                        return (false);
                
		if ($stmt->rowCount() < 1)
                        return (false);

                return (true);
        }
?>