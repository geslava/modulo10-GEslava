<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Location: ./dashboard.php');
    exit;
}

http_response_code(400);
exit;
?>
