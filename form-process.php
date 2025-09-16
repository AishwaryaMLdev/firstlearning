<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['fullName'];
    $email = $_POST['email'];
    // Here, you could save data, send an email, etc.
    echo "Thank you for your submission, " . htmlspecialchars($name) . "!";
}
?>
