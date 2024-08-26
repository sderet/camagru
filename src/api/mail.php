<?php
	require_once "../config.php";

        function sendConfirmationMail($address, $id) {
                $subject = 'Please confirm your email for Camagru';

                $message = 'Hello,\r\n\r\n' .
                        'Please click the following link to confirm this email address for your Camagru account:\r\n' .
                        '<a>'. $_SERVER['SERVER_NAME'] . "/auth/validate_mail.php?id=" . $id . '</a>\r\n\r\n' .
                        'Thank you, the Camagru team';

                $headers = 'From: no-reply@camagru.com' . "\r\n" .
                'Reply-To: no-reply@camagru.com' . "\r\n" .
                'X-Mailer: PHP/' . phpversion();
           
                mail($address, $subject, $message, $headers);
        }
?>