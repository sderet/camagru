<?php
        function get_user_info_from_name($username, $mysqli) {
                $id = '';
                $mail = '';

                $stmt = $mysqli->prepare("SELECT id, mail FROM users WHERE username = ?");
                $stmt->bind_param("s", $username);
                if ($stmt->execute() == false) 
                        return (false);
                
                $stmt->store_result();

		if ($stmt->num_rows != 1)
                        return (false);

		$stmt->bind_result($id, $mail);
		$stmt->fetch();

                return ([
                        "id" => $id,
                        "username" => $username,
                        "mail" => $mail
                ]);
        }
        
        function get_user_info_from_id($id, $mysqli) {
                $username = '';
                $mail = '';

                $stmt = $mysqli->prepare("SELECT username, mail FROM users WHERE id = ?");
                $stmt->bind_param("s", $id);
                if ($stmt->execute() == false) 
                        return (false);
                
                $stmt->store_result();

		if ($stmt->num_rows != 1)
                        return (false);

		$stmt->bind_result($username, $mail);
		$stmt->fetch();

                return ([
                        "id" => $id,
                        "username" => $username,
                        "mail" => $mail
                ]);
        }
        
        function get_post_info_from_id($postid, $mysqli) {
                $image = '';
                $username = '';
                $content = '';
                $created_at = '';

                $stmt = $mysqli->prepare(
                        "SELECT posts.image, users.username, posts.content, posts.created_at
                        FROM posts
                        INNER JOIN users ON posts.userID = users.id
                        WHERE posts.id = ?
                ");
                $stmt->bind_param("s", $postid);
                if ($stmt->execute() == false)
                        return (false);

                $stmt->store_result();

		if ($stmt->num_rows != 1)
                        return (false);

		$stmt->bind_result($image, $username, $content, $created_at);
		$stmt->fetch();

                return ([
                        "image" => $image,
                        "username" => $username,
                        "content" => $content,
                        "created_at" => $created_at
                ]);
        }

        function get_comments_from_post($postid, $mysqli) {
                $stmt = $mysqli->prepare(
                        "SELECT comments.userID, users.username, comments.created_at, comments.content
                        FROM comments
                        INNER JOIN users ON comments.userID = users.id
                        WHERE comments.postID = ? ORDER BY created_at DESC
                ");
                $stmt->bind_param("s", $postid);
                if ($stmt->execute() == false)
                        return (false);

                $stmt->store_result();

		if ($stmt->num_rows < 1)
                        return (false);

                $comments = [];

		$stmt->bind_result($userID, $username, $date, $text);

		while ($stmt->fetch())
                        array_push($comments, ["userID" => $userID, "username" => $username, "date" => $date, "content" => $text]);

                return ($comments);
        }
?>