// Function to handle saving the request with AJAX and SweetAlert
function saveRequest(event) {
    if (event) {
        event.preventDefault();  // Prevent form submission to handle confirmation first
    }

    // Check if any required fields are empty
    let tenantName = document.getElementById('tenantName').value;
    let type = document.getElementById('type').value;
    let description = document.getElementById('description').value;
    let priority = document.getElementById('priority').value;
    let requestDate = document.getElementById('requestDate').value;

    if (!tenantName || !type || !description || !priority || !requestDate) {
        Swal.fire({
            title: 'Error!',
            text: 'Please fill in all required fields before submitting the request.',
            icon: 'error',
            confirmButtonText: 'OK'
        });
        return;  // Prevent the form submission if any required field is empty
    }

    // Show SweetAlert confirmation
    Swal.fire({
        title: 'Are you sure?',
        text: "Do you want to submit this request?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, submit it!',
        cancelButtonText: 'No, cancel!',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            // Gather form data
            let formData = new FormData(document.getElementById('requestForm'));

            // Send the form data via AJAX
            $.ajax({
                url: 'includes/save_request.php',  // Correct path to the PHP file
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                // Success handler for AJAX
                success: function(response) {
                    // Handle the response from the server
                    if (response === "success") {
                        Swal.fire({
                            title: 'Request Saved!',
                            text: 'Your service request has been successfully saved.',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            // Reset form fields after saving
                            resetForm();  // Reset form fields after saving

                            // Reload the page content
                            loadPage('pages/servicerequests.php', 'content', event);
                        });
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: response,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        title: 'Error!',
                        text: 'There was an issue saving the request.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        }
    });
}

// Function to reset the form fields after submission
function resetForm() {
    $('#requestForm')[0].reset();  // Reset the form to clear all fields
}

// Attach event listener for the save button
$(document).ready(function() {
    $("#someContainer").load("servicerequests.php", function() {
        const saveRequestBtn = document.getElementById('saveRequestBtn');
        if (saveRequestBtn) {
            // Add event listener to the save button
            saveRequestBtn.addEventListener('click', saveRequest);
            console.log("Button found and event listener added.");
        } else {
            console.error('Save button not found.');
        }
    });
});
