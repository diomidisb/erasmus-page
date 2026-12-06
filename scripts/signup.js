
document.querySelector("form").addEventListener("submit", function (e) {
    const name = document.getElementById("name").value.trim();
    const surname = document.getElementById("surname").value.trim();
    const am = document.getElementById("am").value.trim();
    const phone = document.getElementById("phone").value.trim();
    const email = document.getElementById("email").value.trim();
    const username = document.getElementById("username").value.trim();
    const password = document.getElementById("password").value;
    const confirmPassword = document.getElementById("confirm-password").value;

    // Έλεγχοι
    const namePattern = /^[^\d]+$/;
    const amPattern = /^2022\d{9}$/;
    const phonePattern = /^\d{10}$/;
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const passwordPattern = /[!@#$%^&*(),.?":{}|<>]/;

    let errorMsg = "";

    if (!namePattern.test(name)) errorMsg += "Το όνομα δεν πρέπει να περιέχει αριθμούς.\n";
    if (!namePattern.test(surname)) errorMsg += "Το επίθετο δεν πρέπει να περιέχει αριθμούς.\n";
    if (!amPattern.test(am)) errorMsg += "Ο Αριθμός Μητρώου πρέπει να ξεκινά με 2022 και να έχει 13 ψηφία.\n";
    if (!phonePattern.test(phone)) errorMsg += "Το τηλέφωνο πρέπει να έχει 10 ψηφία.\n";
    if (!emailPattern.test(email)) errorMsg += "Το email δεν είναι έγκυρο.\n";
    if (password.length < 5 || !passwordPattern.test(password)) errorMsg += "Ο κωδικός πρέπει να έχει τουλάχιστον 5 χαρακτήρες και έναν ειδικό χαρακτήρα.\n";
    if (password !== confirmPassword) errorMsg += "Οι κωδικοί δεν ταιριάζουν.\n";

    if (errorMsg) {
        alert(errorMsg);
        e.preventDefault(); // Σταματά την υποβολή
    }
});
