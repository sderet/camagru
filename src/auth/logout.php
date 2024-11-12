<?php
    session_name("camagru");
    if (!isset($_SESSION))
        session_start();
    session_unset();
    session_destroy();
    header("location: /auth/login");
    exit;
?>