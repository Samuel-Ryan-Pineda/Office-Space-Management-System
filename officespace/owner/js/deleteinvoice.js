function deletePayment(invoiceId) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'No, cancel!',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            // Send the invoiceId to delete_payment.php via AJAX
            $.ajax({
                url: 'includes/delete_payment.php',
                type: 'POST',
                data: { id: invoiceId },
                success: function(response) {
                    if (response === "success") {
                        Swal.fire({
                            title: 'Deleted!',
                            text: 'The payment has been deleted.',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            // Reload the page content after deletion
                            loadPage('pages/billingandinvoicing.php', 'content', event); // Reload the page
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
                        text: 'There was an issue deleting the payment.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        }
    });
}
