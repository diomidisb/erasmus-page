<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}



// Σύνδεση με τη βάση
$conn = new mysqli("localhost", "root", "", "erasmustsel");
if ($conn->connect_error) {
    die("Σφάλμα σύνδεσης: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT name, surname, am, phone, email FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Το προφίλ μου</title>
    <link rel="stylesheet" href="styles/profile.css">
    <link rel="stylesheet" href="styles/navigation.css">
    <link rel="stylesheet" href="styles/rensposive.css">

</head>

    

<body><?php
if (isset($_SESSION['success_messagee'])) {
    echo '<div class="success">' . $_SESSION['success_messagee'] . '</div>';
    unset($_SESSION['success_messagee']);
}
if (isset($_SESSION['error_messagee'])) {
    echo '<div class="error">' . $_SESSION['error_messagee'] . '</div>';
    unset($_SESSION['error_messagee']);
}
?>
    <nav class="navbar">
    <h2>Το προφίλ μου</h2>
    <a href="../index.php">HOME</a>
    </nav>
    <form method="POST" action="backend/update-profile.php">
        <label>Όνομα: <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required></label><br>
        <label>Επώνυμο: <input type="text" name="surname" value="<?= htmlspecialchars($user['surname']) ?>" required></label><br>
        <label>Αριθμός Μητρώου: <input type="text" name="am" value="<?= htmlspecialchars($user['am']) ?>" required></label><br>
        <label>Τηλέφωνο: <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" required></label><br>
        <label>Email: <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required></label><br>
        <label>Νέος Κωδικός (προαιρετικά): <input type="password" name="password"></label><br>
        <label>Επιβεβαίωση Νέου Κωδικού: <input type="password" name="confirm_password"></label><br>
        
        <button type="submit">Αποθήκευση</button>
    </form>
</body>
</html>
