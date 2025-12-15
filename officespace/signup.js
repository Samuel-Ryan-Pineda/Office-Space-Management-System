document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('signupForm');
    if (form) {
        form.addEventListener('submit', function(event) {
            event.preventDefault();
    
            const formData = new FormData(form);
            fetch('signup.php', {
                method: 'POST',
                body: formData,
            })
            .then(response => {
                return response.json(); // Expect JSON response
            })
            .then(data => {
                console.log(data); // Log the data for debugging
                if (data.success) {
                    Swal.fire({
                        title: 'Success',
                        text: data.message,
                        icon: 'success'
                    }).then(() => {
                        // Clear the form fields after successful submission
                        form.reset();
                    });
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: data.message,
                        icon: 'error'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error); // Log any fetch error
                Swal.fire({
                    title: 'Error',
                    text: 'An error occurred. Please try again later.',
                    icon: 'error'
                });
            });
        });
    } else {
        console.error('Signup form not found!');
    }
});
