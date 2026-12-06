<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: signin.html");
    exit;
}

$conn = new mysqli("localhost", "root", "", "erasmustsel");
if ($conn->connect_error) die("Σφάλμα DB: " . $conn->connect_error);

// Ανάκτηση φίλτρων
$min_pct = isset($_GET['min_pct']) ? floatval($_GET['min_pct']) : 0;
$uni_filter = isset($_GET['uni']) ? $conn->real_escape_string($_GET['uni']) : '';
$order_direction = isset($_GET['order']) && strtolower($_GET['order']) === 'asc' ? 'ASC' : 'DESC'; // Προεπιλογή DESC

// Απόκτηση λίστας πανεπιστημίων
$uniList = [];
$uni_q = $conn->query("SELECT DISTINCT university_name AS name FROM universities ORDER BY university_name ASC");

while ($row = $uni_q->fetch_assoc()) {
    $uniList[] = $row['name'];
}

// Δημιουργία WHERE συνθηκών
$where = [];
if ($min_pct > 0) $where[] = "passed_percentage >= $min_pct";
if (!empty($uni_filter)) {
    $where[] = "'$uni_filter' IN (uni1, uni2, uni3)";
}

$where_sql = count($where) ? "WHERE " . implode(" AND ", $where) : "";
$order_sql = "ORDER BY gpa $order_direction";

// Τελικό query
$sql = "SELECT * FROM applications $where_sql $order_sql";
$app_q = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="el">
<head>
  <meta charset="UTF-8">
  <title>Admin – Προβολή Αιτήσεων</title>
  <link rel="stylesheet" href="../styles/rensposive.css">
  <link rel="stylesheet" href="../styles/view_applications.css">
   <link rel="stylesheet" href="../styles/navigation.css">
 
</head>
<body>
      <nav class="navbar">
    <h2>Διαχείριση Αιτήσεων</h2>
    <a href="../index.php">HOME</a>
    </nav>

  <h2>Διαχείριση Αιτήσεων</h2>

  <!-- Φόρμα φίλτρων -->
  <form method="GET" class="filter-form">
    <label>Ελάχιστο ποσοστό επιτυχίας (%)
      <input type="number" name="min_pct" value="<?= htmlspecialchars($min_pct) ?>" min="0" max="100">
    </label>
    <label>Πανεπιστήμιο
      <select name="uni">
        <option value="">Όλα</option>
        <?php foreach ($uniList as $u): ?>
          <option value="<?= htmlspecialchars($u) ?>" <?= $u === $uni_filter ? 'selected' : '' ?>>
            <?= htmlspecialchars($u) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Ταξινόμηση GPA
      <select name="order">
        <option value="desc" <?= $order_direction === 'DESC' ? 'selected' : '' ?>>Φθίνουσα</option>
        <option value="asc" <?= $order_direction === 'ASC' ? 'selected' : '' ?>>Αύξουσα</option>
      </select>
    </label>
    <button type="submit" class="submit-btn">Φιλτράρισμα</button>
  </form>

  <!-- Πίνακας αιτήσεων -->
  <form method="POST" action="save_accepted.php">
    <table>
      <thead>
        <tr>
          <th>Αποδοχή</th>
          <th>Όνομα</th>
          <th>Επώνυμο</th>
          <th>Α.Μ.</th>
          <th>Ποσοστό Μαθημάτων</th>
          <th>Μ.Ο.</th>
          <th>Αγγλικά</th>
          <th>Άλλες Γλώσσες</th>
          <th>1η Επιλογή</th>
          <th>2η Επιλογή</th>
          <th>3η Επιλογή</th>
          <th>Αναλυτική Βαθμολογία</th>
          <th>Πτυχίο Αγγλικών</th>
          <th>Άλλα Πτυχία</th>
          <th>Όροι</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($app = $app_q->fetch_assoc()): ?>
          <tr>
            <td><input type="checkbox" name="accepted[]" value="<?= htmlspecialchars($app['username']) ?>" <?= !empty($app['accepted']) ? 'checked' : '' ?>></td>
            <td><?= htmlspecialchars($app['name']) ?></td>
            <td><?= htmlspecialchars($app['surname']) ?></td>
            <td><?= htmlspecialchars($app['am']) ?></td>
            <td><?= htmlspecialchars($app['passed_percentage']) ?>%</td>
            <td><?= htmlspecialchars($app['gpa']) ?></td>
            <td><?= htmlspecialchars($app['english_level']) ?></td>
            <td><?= $app['other_languages'] === 'yes' ? 'ΝΑΙ' : 'ΟΧΙ' ?></td>
            <td><?= htmlspecialchars($app['uni1']) ?></td>
            <td><?= htmlspecialchars($app['uni2']) ?></td>
            <td><?= htmlspecialchars($app['uni3']) ?></td>
            <td>
              <?php if (!empty($app['grades_file'])): ?>
                <a href="<?= htmlspecialchars($app['grades_file']) ?>" target="_blank">PDF</a>
              <?php endif; ?>
            </td>
            <td>
              <?php if (!empty($app['english_cert_file'])): ?>
                <a href="<?= htmlspecialchars($app['english_cert_file']) ?>" target="_blank">PDF</a>
              <?php endif; ?>
            </td>
            <td>
              <?php if (!empty($app['other_certs_files'])): ?>
                <?php
                  $files = explode(',', $app['other_certs_files']);
                  foreach ($files as $f):
                ?>
                  <a href="<?= htmlspecialchars(trim($f)) ?>" target="_blank">PDF</a><br>
                <?php endforeach; ?>
              <?php endif; ?>
            </td>
            <td><?= !empty($app['terms_accepted']) ? '✅' : '❌' ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
    <button class="apodoxh" type="submit">Αποθήκευση Αποδοχών</button>
  </form>
  <?php
$setting_q = $conn->query("SELECT value FROM settings WHERE name = 'results_published'");
$is_published = $setting_q && $setting_q->num_rows ? intval($setting_q->fetch_assoc()['value']) : 0;
?>

<form method="POST" action="publish_results.php" onsubmit="return confirm('Επιβεβαιώνεις την αλλαγή κατάστασης αποτελεσμάτων;');">
  <?php if ($is_published): ?>
    <button type="submit" style="padding: 10px 20px; background-color: crimson; color: white; border: none; border-radius: 5px;">
      🔒 Απόκρυψη Αποτελεσμάτων
    </button>
    <p style="color: green; margin-top: 10px;">✅ Τα αποτελέσματα είναι **ορατά** στο κοινό.</p>
  <?php else: ?>
    <button type="submit" style="padding: 10px 20px; background-color: #2b7a78; color: white; border: none; border-radius: 5px;">
      📢 Ανακοίνωση Αποτελεσμάτων
    </button>
    <p style="color: red; margin-top: 10px;">❌ Τα αποτελέσματα είναι **κρυφά** από το κοινό.</p>
  <?php endif; ?>
</form>

</body>
</html>
