<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: signin.html");
    exit;
}

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "erasmustsel";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Σφάλμα σύνδεσης: " . $conn->connect_error);
}



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];

    // Διαγραφή προηγούμενης περιόδου (αν υπάρχει)
    $conn->query("DELETE FROM application_period");

    // Εισαγωγή νέας περιόδου
    $stmt = $conn->prepare("INSERT INTO application_period (start_date, end_date) VALUES (?, ?)");
    $stmt->bind_param("ss", $start, $end);

    if ($stmt->execute()) {
        $msg = "✅ Η περίοδος αιτήσεων ορίστηκε επιτυχώς.";
    } else {
        $msg = "❌ Σφάλμα: " . $stmt->error;
    }
}
?>
<link rel="stylesheet" href="../styles/set_period.css">
<link rel="stylesheet" href="../styles/navigation.css">
<link rel="stylesheet" href="../styles/rensposive.css">
    <nav class="navbar">
    <h2>Αλλαγή Ημερομηνίας</h2>
    <a href="../index.php">HOME</a>
    </nav>

<h2 class="ait">Καθορισμός Περιόδου Αιτήσεων</h2>

<form method="POST">
  Από: <input type="date" name="start_date" required><br><br>
  Έως: <input type="date" name="end_date" required><br><br>
  <button type="submit">Ορισμός</button>
</form>

<?php if (isset($msg)) echo "<p>$msg</p>"; ?>
