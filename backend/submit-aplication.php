<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../backend/noaccses.php");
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





$username = $_SESSION['username'];
$name = $_POST['name'];
$surname = $_POST['surname'];
$am = $_POST['am'];
$passed_percentage = $_POST['passed-percentage'];
$gpa = $_POST['gpa'];
$english_level = $_POST['english-level'];
$other_languages = $_POST['other-languages'];
$uni1 = $_POST['uni1'];
$uni2 = $_POST['uni2'];
$uni3 = $_POST['uni3'];

$terms_accepted = isset($_POST['terms']) ? 1 : 0;


if (!isset($_POST['terms'])) {
    die("Πρέπει να αποδεχθείτε τους όρους.");
}

$target_dir = "uploads/";
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}

// Αναλυτική βαθμολογία (υποχρεωτικό)
$grades_file = $target_dir . uniqid() . "_" . basename($_FILES["grades"]["name"]);
if (!move_uploaded_file($_FILES["grades"]["tmp_name"], $grades_file)) {
    die("Σφάλμα ανεβάσματος αναλυτικής βαθμολογίας.");
}

// Πτυχίο Αγγλικών (προαιρετικό)
$english_cert_file = '';
if (!empty($_FILES["english-cert"]["name"])) {
    $english_cert_file = $target_dir . uniqid() . "_" . basename($_FILES["english-cert"]["name"]);
    if (!move_uploaded_file($_FILES["english-cert"]["tmp_name"], $english_cert_file)) {
        die("Σφάλμα ανεβάσματος πτυχίου αγγλικών.");
    }
}

// Πτυχία άλλων γλωσσών (πολλαπλά)
$other_cert_paths = [];
if (!empty($_FILES['other-certs']['name'][0])) {
foreach ($_FILES['other-certs']['name'] as $key => $file_name) {
    $tmp_name = $_FILES['other-certs']['tmp_name'][$key];
    $path = $target_dir . uniqid() . "_" . basename($file_name);
    if (move_uploaded_file($tmp_name, $path)) {
        $other_cert_paths[] = $path;
    }
}

}
$other_certs_files = implode(",", $other_cert_paths);

$stmt = $conn->prepare("INSERT INTO applications 
(username, name, surname, am, passed_percentage, gpa, english_level, other_languages, grades_file, english_cert_file, other_certs_files, uni1, uni2, uni3, terms_accepted) 
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("ssssddssssssssi", $username, $name, $surname, $am, $passed_percentage, $gpa, $english_level, $other_languages, $grades_file, $english_cert_file, $other_certs_files, $uni1, $uni2, $uni3, $terms_accepted);

if ($stmt->execute()) {
    $_SESSION['success_messageee'] = "Η αίτησή σας υποβλήθηκε επιτυχώς";
} else {
    $_SESSION['error_messageee'] = "Κάτι πήγε λάθος με την υποβολή!";
}

$stmt->close();
$conn->close();
header("Location: ../aplication.php");
exit;
?>
