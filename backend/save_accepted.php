<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: signin.html");
    exit;
}

$conn = new mysqli("localhost", "root", "", "erasmustsel");
if ($conn->connect_error) die("Σφάλμα σύνδεσης: " . $conn->connect_error);

// Παίρνουμε όλα τα usernames από τη βάση
$result = $conn->query("SELECT username FROM applications");
$usernames = [];
while($row = $result->fetch_assoc()) {
    $usernames[] = $row['username'];
}

// Πάρε τα accepted που στάλθηκαν από τη φόρμα (αν υπάρχουν)
$accepted = isset($_POST['accepted']) && is_array($_POST['accepted']) ? $_POST['accepted'] : [];

// Για κάθε username, κάνε update το accepted ανάλογα με το αν είναι στη λίστα
foreach ($usernames as $user) {
    $userEscaped = $conn->real_escape_string($user);
    $isAccepted = in_array($user, $accepted) ? 1 : 0;
    $conn->query("UPDATE applications SET accepted = $isAccepted WHERE username = '$userEscaped'");
}

header("Location: view_applications.php");
exit;
?>
