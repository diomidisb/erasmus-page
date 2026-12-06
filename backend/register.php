<?php
session_start(); // ✅ Προστέθηκε

// Σύνδεση με τη βάση δεδομένων
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "erasmustsel";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Σφάλμα σύνδεσης: " . $conn->connect_error);
}

// Λήψη δεδομένων από τη φόρμα
$name = $_POST['name'];
$surname = $_POST['surname'];
$am = $_POST['am'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$username = $_POST['username'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm-password'];

// Έλεγχος αν υπάρχει ήδη ο χρήστης
$checkSql = "SELECT id FROM users WHERE username = ?";
$checkStmt = $conn->prepare($checkSql);
$checkStmt->bind_param("s", $username);
$checkStmt->execute();
$checkStmt->store_result();

if ($checkStmt->num_rows > 0) {
    $_SESSION['error_message'] = "Το όνομα χρήστη χρησιμοποιείται ήδη.";
    header("Location: ../sign-up.php");
    exit;
}
$checkStmt->close();

// Έλεγχος αν οι κωδικοί ταιριάζουν
if ($password !== $confirm_password) {
    $_SESSION['error_message'] = "Οι κωδικοί δεν ταιριάζουν!";
    header("Location: ../sign-up.php");
    exit;
}

// Hash του κωδικού
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Εισαγωγή στη βάση
$sql = "INSERT INTO users (name, surname, am, phone, email, username, password)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssss", $name, $surname, $am, $phone, $email, $username, $hashed_password);

if ($stmt->execute()) {
    $_SESSION['success_message'] = "Η εγγραφή σας έγινε με επιτυχία!";
    header("Location: ../login.php");
    exit;
} else {
    $_SESSION['error_message'] = "Σφάλμα κατά την εγγραφή. Προσπαθήστε ξανά.";
    header("Location: ../sign-up.php");
    exit;
}

$stmt->close();
$conn->close();
?>
