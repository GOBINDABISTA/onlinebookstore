<?php
session_start();
include "db_conn.php";  // ✅ Reuse your existing PDO connection

if (isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    if (empty($name) || empty($email) || empty($message)) {
        $_SESSION['error'] = "⚠️ All fields are required!";
        header("Location: contact.php");
        exit();
    }

    try {
        $sql = "INSERT INTO messages (name, email, message) VALUES (:name, :email, :message)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':message', $message);

        $stmt->execute();

        $_SESSION['success'] = "✅ Your message has been sent successfully!";
        header("Location: contact.php");
        exit();
    } catch (PDOException $e) {
        $_SESSION['error'] = "❌ Error: " . $e->getMessage();
        header("Location: contact.php");
        exit();
    }
} else {
    $_SESSION['error'] = "Invalid request.";
    header("Location: contact.php");
    exit();
}
?>
