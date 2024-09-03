<?php
	require_once "../config.php";

        function sendConfirmationMail($address, $id) {
                $subject = 'Please confirm your email for Camagru';

                $message = '<html><body>' .
                        'Hello,<br><br>' .
                        'Please click the following link to confirm this email address for your Camagru account: ' .
                        '<a href="http://'. $_SERVER['HTTP_HOST'] . "/auth/validate_mail?id=" . $id . '">Link</a><br><br>' .
                        'Thank you, the Camagru team' .
                        '</body></html>';

                $headers[] = 'MIME-Version: 1.0';
                $headers[] = 'Content-type: text/html; charset=iso-8859-1';
                $headers[] = 'From: no-reply@camagru.com';
                $headers[] = 'Reply-To: no-reply@camagru.com';
                $headers[] = 'X-Mailer: PHP/' . phpversion();

                mail($address, $subject, $message, implode("\r\n", $headers));
        }
?>