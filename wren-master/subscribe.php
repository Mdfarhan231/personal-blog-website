<?php
include 'db_connect.php';

function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['email']);

    if (!isValidEmail($email)) {
        echo "Invalid email format.";
        exit;
    }

    // Prevent duplicate emails
    $checkQuery = "SELECT * FROM subscribers WHERE email = $1";
    $checkResult = pg_query_params($conn, $checkQuery, array($email));

    if (pg_num_rows($checkResult) > 0) {
        echo "This email is already subscribed.";
        exit;
    }

    // Insert new email
    $query = "INSERT INTO subscribers (email) VALUES ($1)";
    $result = pg_query_params($conn, $query, array($email));

    if ($result) {
        echo "Subscription successful!";
    } else {
        echo "Database error: " . pg_last_error($conn);
    }
}
?>
