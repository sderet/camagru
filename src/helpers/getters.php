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
        
        function get_post_from_id($postid, $mysqli) {
                $image = '';

                $stmt = $mysqli->prepare("SELECT image FROM posts WHERE id = ?");
                $stmt->bind_param("s", $postid);
                if ($stmt->execute() == false)
                        return (false);

                $stmt->store_result();

		if ($stmt->num_rows != 1)
                        return (false);

		$stmt->bind_result($image);
		$stmt->fetch();

                return ($image);
        }

        function get_comments_from_post($postid, $mysqli) {
                $stmt = $mysqli->prepare("SELECT userID, created_at, content FROM comments WHERE postID = ? ORDER BY created_at DESC");
                $stmt->bind_param("s", $postid);
                if ($stmt->execute() == false)
                        return (false);

                $stmt->store_result();

		if ($stmt->num_rows < 1)
                        return (false);

                
                $comments = [];

		$stmt->bind_result($userID, $date, $text);

		while ($stmt->fetch())
                        array_push($comments, ["userID" => $userID, "date" => $date, "content" => $text]);

                return ($comments);
        }
?>