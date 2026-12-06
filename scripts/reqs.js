
document.getElementById("check-form").addEventListener("submit", function(e) {
    e.preventDefault();

    const year = parseInt(document.getElementById("year").value);
    const passedCourses = parseFloat(document.getElementById("passed-courses").value);
    const average = parseFloat(document.getElementById("average").value);
    const englishCert = document.querySelector('input[name="english-cert"]:checked');

    let resultMsg = "";
    let meetsRequirements = true;

    if (year < 2) {
        resultMsg += "✘ Πρέπει να βρίσκεστε τουλάχιστον στο 2ο έτος σπουδών.<br>";
        meetsRequirements = false;
    }

    if (passedCourses < 70) {
        resultMsg += "✘ Το ποσοστό περασμένων μαθημάτων πρέπει να είναι ≥ 70%.<br>";
        meetsRequirements = false;
    }

    if (average < 6.5) {
        resultMsg += "✘ Ο μέσος όρος πρέπει να είναι ≥ 6.5.<br>";
        meetsRequirements = false;
    }

    if (!englishCert || !["B2", "C1", "C2"].includes(englishCert.value)) {
        resultMsg += "✘ Απαιτείται πιστοποιητικό αγγλικών επιπέδου B2 ή ανώτερο.<br>";
        meetsRequirements = false;
    }

    const resultDiv = document.getElementById("result-message");

    if (meetsRequirements) {
        resultDiv.innerHTML = "✔ Συγχαρητήρια! Πληροίτε όλες τις ελάχιστες προϋποθέσεις για το πρόγραμμα Erasmus.";
        resultDiv.style.color = "green";
    } else {
        resultDiv.innerHTML = resultMsg;
        resultDiv.style.color = "red";
    }
});

