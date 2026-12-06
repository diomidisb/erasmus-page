<!DOCTYPE html>
<lang="el">
<head>
    <meta charset="UTF-8" />
    <title>Διαχείριση Συνεργαζόμενων Πανεπιστημίων</title>
    <link rel="stylesheet" href="../styles/rensposive.css">
  <link rel="stylesheet" href="../styles/manage_universities.css">
   <link rel="stylesheet" href="../styles/navigation.css">
</head>
<header>
<nav class="navbar">
    <h2>Διαχείριση Πανεπιστημίων</h2>
    <a href="../index.php">HOME</a>
    </nav>

</header>

<body>
    <h1>Διαχείριση Συνεργαζόμενων Πανεπιστημίων</h1>

    <div>
        <h2>Προσθήκη νέου Πανεπιστημίου</h2>
        <div class="form-row">
            <label>Όνομα Πανεπιστημίου:</label>
            <input type="text" id="new_name" />
        </div>
        <div class="form-row">
            <label>Χώρα:</label>
            <input type="text" id="new_country" />
        </div>
        <button onclick="addUniversity()">Προσθήκη</button>
        <p id="add_result"></p>
    </div>

    <hr>

    <div>
        <h2>Λίστα Πανεπιστημίων</h2>
        <button onclick="loadUniversities()">Φόρτωση Πανεπιστημίων</button>
        <p id="load_result"></p>
        <table id="universities_table" style="display:none;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Όνομα</th>
                    <th>Χώρα</th>
                    <th>Επεξεργασία</th>
                    <th>Διαγραφή</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

    <hr>

    <div id="edit_section" style="display:none;">
        <h2>Επεξεργασία Πανεπιστημίου (ID: <span id="edit_id"></span>)</h2>
        <div class="form-row">
            <label>Όνομα Πανεπιστημίου:</label>
            <input type="text" id="edit_name" />
        </div>
        <div class="form-row">
            <label>Χώρα:</label>
            <input type="text" id="edit_country" />
        </div>
        <button onclick="updateUniversity()">Αποθήκευση Αλλαγών</button>
        <button onclick="cancelEdit()">Άκυρο</button>
        <p id="edit_result"></p>
    </div>

<script>
const apiURL = 'universities_api.php';

function loadUniversities() {
    fetch(apiURL)
    .then(res => res.json())
    .then(data => {
        if (data.error) {
            document.getElementById('load_result').textContent = "Σφάλμα: " + data.error;
            return;
        }
        const tbody = document.querySelector("#universities_table tbody");
        tbody.innerHTML = '';
        data.forEach(u => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${u.university_id}</td>
                <td>${escapeHtml(u.university_name)}</td>
                <td>${escapeHtml(u.country)}</td>
                <td><button onclick="editUniversity(${u.university_id}, '${escapeJs(u.university_name)}', '${escapeJs(u.country)}')">Επεξεργασία</button></td>
                <td><button onclick="deleteUniversity(${u.university_id})" style="color:red;">Διαγραφή</button></td>
            `;
            tbody.appendChild(tr);
        });
        document.getElementById('universities_table').style.display = 'table';
        document.getElementById('load_result').textContent = '';
    })
    .catch(e => {
        document.getElementById('load_result').textContent = 'Σφάλμα φόρτωσης δεδομένων.';
    });
}

function addUniversity() {
    const name = document.getElementById('new_name').value.trim();
    const country = document.getElementById('new_country').value.trim();
    const resElem = document.getElementById('add_result');
    resElem.textContent = '';

    if (!name || !country) {
        resElem.textContent = 'Συμπλήρωσε όλα τα πεδία.';
        resElem.className = 'error';
        return;
    }

    fetch(apiURL, {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({university_name: name, country: country})
    })
    .then(res => res.json())
    .then(data => {
        if (data.error) {
            resElem.textContent = 'Σφάλμα: ' + data.error;
            resElem.className = 'error';
        } else {
            resElem.textContent = 'Πανεπιστήμιο προστέθηκε με ID ' + data.university_id;
            resElem.className = 'success';
            document.getElementById('new_name').value = '';
            document.getElementById('new_country').value = '';
            loadUniversities();
        }
    })
    .catch(() => {
        resElem.textContent = 'Αποτυχία κατά τη σύνδεση με το API.';
        resElem.className = 'error';
    });
}

let editId = null;

function editUniversity(id, name, country) {
    editId = id;
    document.getElementById('edit_id').textContent = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_country').value = country;
    document.getElementById('edit_section').style.display = 'block';
    window.scrollTo(0, document.body.scrollHeight);
}

function cancelEdit() {
    editId = null;
    document.getElementById('edit_section').style.display = 'none';
    document.getElementById('edit_result').textContent = '';
}

function updateUniversity() {
    const name = document.getElementById('edit_name').value.trim();
    const country = document.getElementById('edit_country').value.trim();
    const resElem = document.getElementById('edit_result');
    resElem.textContent = '';

    if (!name || !country) {
        resElem.textContent = 'Συμπλήρωσε όλα τα πεδία.';
        resElem.className = 'error';
        return;
    }

    fetch(apiURL + '?id=' + editId, {
        method: 'PUT',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({university_name: name, country: country})
    })
    .then(res => res.json())
    .then(data => {
        if (data.error) {
            resElem.textContent = 'Σφάλμα: ' + data.error;
            resElem.className = 'error';
        } else {
            resElem.textContent = 'Ενημερώθηκε επιτυχώς.';
            resElem.className = 'success';
            cancelEdit();
            loadUniversities();
        }
    })
    .catch(() => {
        resElem.textContent = 'Αποτυχία κατά τη σύνδεση με το API.';
        resElem.className = 'error';
    });
}

function deleteUniversity(id) {
    if (!confirm("Είσαι σίγουρος ότι θέλεις να διαγράψεις το πανεπιστήμιο με ID " + id + ";")) return;

    fetch(apiURL + '?id=' + id, { method: 'DELETE' })
    .then(res => res.json())
    .then(data => {
        if (data.error) {
            alert('Σφάλμα: ' + data.error);
        } else {
            alert('Διαγράφηκε επιτυχώς.');
            loadUniversities();
        }
    })
    .catch(() => {
        alert('Αποτυχία κατά τη σύνδεση με το API.');
    });
}

// Για αποφυγή XSS στις εμφανίσεις
function escapeHtml(text) {
    const map = {
        '&': "&amp;",
        '<': "&lt;",
        '>': "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    };
    return text.replace(/[&<>"']/g, m => map[m]);
}

// Για απόδοση κειμένου σε attributes JS (π.χ. onclick)
function escapeJs(text) {
    return text.replace(/'/g, "\\'");
}

// Φόρτωσε την λίστα αυτόματα μόλις ανοίξει η σελίδα
window.onload = loadUniversities;
</script>
</body>
</html>
