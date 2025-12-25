document.addEventListener("DOMContentLoaded", function () {
    let form = document.querySelector("form");

    form.addEventListener("submit", function (event) {
        let name = document.querySelector("input[name='name']").value;
        let email = document.querySelector("input[name='email']").value;

        if (name.length < 3) {
            alert("Name must be at least 3 characters!");
            event.preventDefault();
        }

        if (!email.includes("@")) {
            alert("Invalid email format!");
            event.preventDefault();
        }
    });
});
