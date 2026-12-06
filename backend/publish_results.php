<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("⛔ Μη εξουσιοδοτημένη πρόσβαση.");
}

$conn = new mysqli("localhost", "root", "", "erasmustsel");
if ($conn->connect_error) die("Σφάλμα DB: " . $conn->connect_error);

// Ανάγνωση τρέχουσας τιμής
$result = $conn->query("SELECT value FROM settings WHERE name = 'results_published'");
$current = $result && $result->num_rows ? intval($result->fetch_assoc()['value']) : 0;

// Αναστροφή τιμής
$new_value = $current ? 0 : 1;
$conn->query("UPDATE settings SET value = $new_value WHERE name = 'results_published'");

header("Location: view_applications.php?toggle=" . $new_value);
exit;
?>
