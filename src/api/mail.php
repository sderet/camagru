<?php
	require_once "../config.php";

        function sendConfirmationMail($address, $id) {
                $subject = 'Please confirm your email for Camagru';

                $message = 'Hello,\n
                Please click the following link to confirm your email address for your newly created Camagru account:' .
                '<a>'. $_SERVER['SERVER_NAME'] . "/auth/validate_email.php?id=" . $id . '</a>';

                $headers = 'From: no-reply@camagru.com' . "\r\n" .
                'Reply-To: no-reply@camagru.com' . "\r\n" .
                'X-Mailer: PHP/' . phpversion();
           
                if (mail($address, $subject, $message, $headers))
                        echo "Success";
                else {
                        echo "error: ";
                        echo error_get_last();
                }
        }
?>