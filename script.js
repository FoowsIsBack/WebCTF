document.getElementById("loginForm").addEventListener("submit", function(event) {
    event.preventDefault();

    const username = document.getElementById("username").value;
    const password = document.getElementById("password").value;

    if (username === "test" && password === "@testing123") {
        window.location.href = "key.html";
    } else {
        alert("Invalid username or password");
    }
});