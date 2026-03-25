document.getElementById('userForm').addEventListener('submit', function (e) {
    const name = document.getElementById('username').value;
    const email = document.getElementById('email').value;

    // Simple Validation
    if (name.length < 3) {
        alert("Naam kam az kam 3 characters ka hona chahiye!");
        e.preventDefault(); // Form submit nahi hoga
        return;
    }

    // Success Message before PHP takes over
    console.log("Validating data via JS... All good!");
    document.getElementById('submitBtn').innerText = "Sending to Database...";
});