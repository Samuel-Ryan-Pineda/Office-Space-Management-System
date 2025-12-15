document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('.sign-in form');
    const emailInput = document.querySelector('input[name="emailLogin"]');
    const passwordInput = document.querySelector('input[name="passwordLogin"]');

    if (!form || !emailInput || !passwordInput) {
        console.error('Form or input fields not found');
        return;
    }

    form.addEventListener('submit', function(event) {
        event.preventDefault(); // Prevent the default form submission

        // Get the form data
        const email = emailInput.value;
        const password = passwordInput.value;

        // Log the values of email and password
        console.log('Email:', email);
        console.log('Password:', password);document.addEventListener('DOMContentLoaded', function () {
            const form = document.querySelector('.sign-in form');
            const emailInput = document.querySelector('input[name="emailLogin"]');
            const passwordInput = document.querySelector('input[name="passwordLogin"]');
        
            if (!form || !emailInput || !passwordInput) {
                console.error('Form or input fields not found');
                return;
            }
        
            form.addEventListener('submit', function(event) {
                event.preventDefault(); // Prevent the default form submission
        
                // Get the form data
                const email = emailInput.value.trim();
                const password = passwordInput.value.trim();
        
                // Simple validation
                if (!email || !password) {
                    Swal.fire("Error", "Please enter both Email or Phone and Password.", "error");
                    return;
                }
        
                // Prepare data to send to the server
                const formData = new FormData();
                formData.append('email', email);
                formData.append('password', password);
        
                // Send data using AJAX
                fetch('login.php', {
                    method: 'POST',
                    body: formData,
                })
                .then(response => response.text())
                .then(responseText => {
                    if (responseText.includes('Success')) {
                        window.location.href = 'owner/index.php';
                    } else {
                        Swal.fire("Error", responseText, "error");
                    }
                })
                .catch(error => {
                    Swal.fire("Error", "An error occurred during login.", "error");
                });
            });
        });
        

        // Simple validation
        if (!email || !password) {
            Swal.fire("Error", "Please enter both email and password.", "error");
            return;
        }

        // Prepare data to send to the server
        const formData = new FormData();
        formData.append('email', email);
        formData.append('password', password);

        // Send data using AJAX
        fetch('login.php', {
            method: 'POST',
            body: formData,
        })
        .then(response => response.text())
        .then(responseText => {
            console.log('Response:', responseText);  // Debugging step: Log the response from PHP
            if (responseText.includes('Success')) {
                // If login is successful, redirect to the dashboard
                window.location.href = 'owner/index.php';
            } else {
                // If login failed, show the error message
                Swal.fire("Error", responseText, "error");
            }
        })
        .catch(error => {
            Swal.fire("Error", "An error occurred during login.", "error");
        });
    });
});
