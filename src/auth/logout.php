<?php
    if (!isset($_SESSION))
    {
        session_name("camagru");
        session_start();
    }
    session_unset();
    session_destroy();
    header("location: /auth/login");
    exit;
?>