<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_messagee'] = "Δεν είστε συνδεδεμένος.";
    header("Location: ../profile.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "erasmustsel");
if ($conn->connect_error) {
    $_SESSION['error_messagee'] = "Σφάλμα σύνδεσης στη βάση.";
    header("Location: ../profile.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$name = $_POST['name'];
$surname = $_POST['surname'];
$am = $_POST['am'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

$errors = [];

// === ΕΛΕΓΧΟΙ ===
if (preg_match('/\d/', $name)) {
    $errors[] = "Το όνομα δεν πρέπει να περιέχει αριθμούς.";
}
if (preg_match('/\d/', $surname)) {
    $errors[] = "Το επώνυμο δεν πρέπει να περιέχει αριθμούς.";
}
if (!preg_match('/^2022\d{9}$/', $am)) {
    $errors[] = "Ο Αριθμός Μητρώου πρέπει να έχει 13 ψηφία και να ξεκινά με 2022.";
}
if (!preg_match('/^\d{10}$/', $phone)) {
    $errors[] = "Το τηλέφωνο πρέπει να αποτελείται από 10 ψηφία.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Το email δεν είναι έγκυρο.";
}
if (!empty($password)) {
    if (strlen($password) < 5 || !preg_match('/[^a-zA-Z0-9]/', $password)) {
        $errors[] = "Ο κωδικός πρέπει να έχει τουλάχιστον 5 χαρακτήρες και 1 σύμβολο.";
    }
    if ($password !== $confirm_password) {
        $errors[] = "Οι κωδικοί δεν ταιριάζουν.";
    }
}

// === Αν υπάρχουν λάθη, δείξε τα όλα μαζί ===
if (!empty($errors)) {
    $_SESSION['error_messagee'] = implode("<br>", $errors);
    header("Location: ../profile.php");
    exit;
}

// === Ενημέρωση ===
if (!empty($password)) {
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $sql = "UPDATE users SET name=?, surname=?, am=?, phone=?, email=?, password=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssi", $name, $surname, $am, $phone, $email, $hashed_password, $user_id);
} else {
    $sql = "UPDATE users SET name=?, surname=?, am=?, phone=?, email=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssi", $name, $surname, $am, $phone, $email, $user_id);
}

if ($stmt->execute()) {
    $_SESSION['success_messagee'] = "Τα στοιχεία σας τροποποιήθηκαν με επιτυχία!";
} else {
    $_SESSION['error_messagee'] = "Κάτι πήγε λάθος κατά την ενημέρωση.";
}

$stmt->close();
$conn->close();
header("Location: ../profile.php");
exit;
