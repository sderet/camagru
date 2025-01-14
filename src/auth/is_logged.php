<?php
	// Redirect if not logged in
	if (!isset($_SESSION["logged"]) || $_SESSION["logged"] !== true){
		// Destroy the session if they aren't already logged in, so we can start a session anew later
		require ROOT_PATH . "/auth/logout.php";
	}
?>