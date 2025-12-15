var updateSpaceModal, updateSpaceForm, updateCancelBtn;

document.addEventListener('DOMContentLoaded', function() {
    initializeUpdateSpaceModal();
});

function closeUpdateSpaceModal() {
    if (updateSpaceModal) {
        updateSpaceModal.style.display = "none";
    }
}

function initializeUpdateSpaceModal() {
    updateSpaceModal = document.getElementById("updateSpaceModal");
    updateCancelBtn = document.getElementById("updateCancelBtn");
    updateSpaceForm = document.getElementById("updateSpaceForm");

    // Ensure modal, form, and cancel button exist before adding event listeners
    if (updateSpaceModal && updateCancelBtn && updateSpaceForm) {
        // Attach event listener to all update buttons
        document.querySelectorAll('.updateSpaceBtn').forEach(function(button) {
            button.onclick = function() {
                var officeSpaceId = this.getAttribute('data-id');
                var floorNumber = this.getAttribute('data-floor');
                var size = this.getAttribute('data-size');
                var monthlyRate = this.getAttribute('data-rate');
                var availability = this.getAttribute('data-availability');
                
                console.log("Opening modal for Office Space ID:", officeSpaceId);

                // Load current office space data into the form
                document.getElementById('updateOfficeSpaceID').value = officeSpaceId;
                document.getElementById('updateFloorNumber').value = floorNumber;
                document.getElementById('updateSize').value = size;
                document.getElementById('updateMonthlyRate').value = monthlyRate;
                document.getElementById('updateAvailability').value = availability;

                // Show the modal
                updateSpaceModal.style.display = "block";
            };
        });

        // Close modal on cancel button click
        updateCancelBtn.onclick = closeUpdateSpaceModal;

        // Close modal if the Tenant clicks outside
        window.onclick = function(event) {
            if (event.target == updateSpaceModal) {
                closeUpdateSpaceModal();
            }
        };

        // Handle form submission for updating office space
        updateSpaceForm.onsubmit = function(e) {
            e.preventDefault(); // Prevent the default form submission

            $.ajax({
                type: "POST",
                url: "includes/update_officespace_data.php",
                data: $(updateSpaceForm).serialize(),
                dataType: "json",
                success: function(response) {
                    console.log("Response:", response);
                    // Close the modal before showing SweetAlert
                    closeUpdateSpaceModal();
                    updateSpaceForm.reset(); // Reset the form

                    // After closing the modal, display SweetAlert
                    if (response.status == 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.message || 'Office space updated successfully!',
                            showConfirmButton: true
                        }).then(function() {
                            // Reload the page after SweetAlert confirmation
                            loadPage('pages/spacemanagement.php', 'content', { currentTarget: document.getElementById('spacemanagementLink') });
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: response.message || 'Unknown error occurred',
                            showConfirmButton: true
                        });
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.log("AJAX Error:", textStatus, errorThrown);
                    closeUpdateSpaceModal(); // Ensure modal is closed on error
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'An error occurred while updating the office space.',
                        showConfirmButton: true
                    });
                },
                beforeSend: function() {
                    // Debugging: Log the data being sent
                    console.log("Data being sent:", $(updateSpaceForm).serialize());
                }
            });
        };
    } else {
    }
}
