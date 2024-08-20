<?php
    session_unset();
    session_destroy();
    header("location: /auth/login");
    exit;
?>