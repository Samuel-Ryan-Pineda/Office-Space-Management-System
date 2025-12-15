$(document).on('click', '.deleteOfficeBtn', function() {
    var officeId = $(this).data('id');
    
    // Check if Swal is defined (SweetAlert2)
    if (typeof Swal === 'function') {
        // Confirm before deleting
        Swal.fire({
            title: 'Are you sure?',
            text: 'You won’t be able to revert this!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'No, keep it'
        }).then((result) => {
            if (result.isConfirmed) {
                // Send the request to delete the office space
                $.ajax({
                    url: 'includes/delete_officespace_data.php',
                    type: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({ id: officeId }),
                    success: function(response) {
                        console.log("Raw response:", response); // Log the response to check its content
                        try {
                            var result = JSON.parse(response);
                            if (result.success) {
                                Swal.fire(
                                    'Deleted!',
                                    'The office space has been deleted.',
                                    'success'
                                );
                                // Remove the table row from the UI
                                $('button[data-id="' + officeId + '"]').closest('tr').remove();
                            } else {
                                Swal.fire(
                                    'Error!',
                                    result.message || 'There was an issue deleting the office space.',
                                    'error'
                                );
                            }
                        } catch (e) {
                            console.error("Failed to parse JSON:", e);
                            Swal.fire(
                                'Error!',
                                'Oop!, you can not delete an occupied space. Please remove the tenant first!',
                                'error'
                            );
                        }
                    },
                    error: function() {
                        Swal.fire(
                            'Error!',
                            'Could not connect to the server.',
                            'error'
                        );
                    }
                });
            }
        });
    } else {
        console.error("SweetAlert2 (Swal) is not defined.");
    }
});

