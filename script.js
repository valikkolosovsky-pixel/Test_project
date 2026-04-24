document.addEventListener("DOMContentLoaded", () => {
  const form = document.querySelector(".main-form");
  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  form.addEventListener("submit", function (event) {
    event.preventDefault();

    let isValid = true;
    const fields = ["name", "email", "budget", "subject", "message"];

    fields.forEach(field => {
      const input = document.getElementById(field);
      input.classList.remove("error");

      if (!input.value.trim()) {
        input.classList.add("error");
        isValid = false;
      }
    });

    const emailField = document.getElementById("email");

    if (!emailPattern.test(emailField.value.trim())) {
      emailField.classList.add("error");
      isValid = false;
    }

    if (isValid) {
      const formData = {
        name: document.getElementById("name").value.trim(),
        email: document.getElementById("email").value.trim(),
        budget: document.getElementById("budget").value.trim(),
        subject: document.getElementById("subject").value.trim(),
        message: document.getElementById("message").value.trim()
      };

            fetch("http://localhost/test_project/subscriptions.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/json"
        },
        body: JSON.stringify(formData)
      })
      .then(response => response.json())
      .then(data => {
        alert(data.message);

        if (data.success) {
          form.reset();
        }
      })
      .catch(error => {
        console.log(error);
        alert("Сталася помилка.");
      });
    }
  });
});