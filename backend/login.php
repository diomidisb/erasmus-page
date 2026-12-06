<?php
session_start();

// Σύνδεση με τη βάση δεδομένων
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "erasmustsel";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Σφάλμα σύνδεσης: " . $conn->connect_error);
}

// Παίρνουμε τιμές από POST
$username = $_POST['username'];
$password = $_POST['password'];

// Βρίσκουμε τον χρήστη στη βάση
$sql = "SELECT * FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    // Έλεγχος κωδικού
    if (password_verify($password, $user['password'])) {
        // Επιτυχής σύνδεση
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role']; 
        header("Location: ../index.php"); 
        exit;
    } else {
        $_SESSION['error_message'] = "Λάθος κωδικός.";
        header("Location: ../login.php");
        exit;
    }
} else {
    $_SESSION['error_message'] = "Ο χρήστης δεν βρέθηκε.";
    header("Location: ../login.php");
    exit;
}

$stmt->close();
$conn->close();
?>
