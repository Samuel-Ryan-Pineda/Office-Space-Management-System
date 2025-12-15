var addSpaceModal, addSpaceBtn, addCancelBtn, addSpaceForm;

document.addEventListener('DOMContentLoaded', function() {
    initializeAddSpaceModal();
});

function closeAddSpaceModal() {
    if (addSpaceModal) {
        addSpaceModal.style.display = "none";
    }
}

function initializeAddSpaceModal() {
    addSpaceModal = document.getElementById("addSpaceModal");
    addSpaceBtn = document.getElementById("addSpaceBtn");
    addCancelBtn = document.getElementById("addCancelBtn");
    addSpaceForm = document.getElementById("addSpaceForm");

    // Ensure modal, buttons, and form exist before adding event listeners
    if (addSpaceModal && addSpaceBtn && addCancelBtn && addSpaceForm) {
        addSpaceBtn.onclick = function() {
            addSpaceModal.style.display = "block";
        }

        addCancelBtn.onclick = closeAddSpaceModal;

        window.onclick = function(event) {
            if (event.target == addSpaceModal) {
                closeAddSpaceModal();
            }
        };

        // Handle form submission
        addSpaceForm.onsubmit = function(e) {
            e.preventDefault(); // Prevent the default form submission

            $.ajax({
                type: "POST",
                url: "includes/save_officespace_data.php",
                data: $(addSpaceForm).serialize(),
                dataType: "json",
                success: function(response) {
                    console.log("Response:", response); // Log the response for debugging

                    // Check for success or error status
                    if (response.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.message || 'Office space added successfully!',
                            showConfirmButton: true
                        });

                        // Close the modal explicitly
                        addSpaceModal.style.display = "none"; // Fully close the modal
                        addSpaceForm.reset(); // Reset the form

                        // Reload the spacemanagement page
                        loadPage('pages/spacemanagement.php', 'content', { currentTarget: document.getElementById('spacemanagementLink') });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: response.message || 'Unknown error occurred.',
                            showConfirmButton: true
                        });
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.log("AJAX Error:", textStatus, errorThrown); // Log the error for debugging
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Seems like the Office Space Number already exists or number is too high. Please try again.',
                        showConfirmButton: true
                    });
                }
            });
        };
    } else {
    }
}
