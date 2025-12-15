function removeTenant(button) {
    // Get the tenant ID from the button's data attribute
    var tenantID = button.getAttribute('data-tenant-id');

    // Show SweetAlert confirmation dialog
    Swal.fire({
        title: 'Are you sure?',
        text: "This tenant will be removed and their office space will be marked as available.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, remove tenant',
        cancelButtonText: 'Cancel',
        reverseButtons: false
    }).then((result) => {
        if (result.isConfirmed) {
            // If the Tenant confirms, send an AJAX request to remove the tenant
            var xhr = new XMLHttpRequest();
            xhr.open('POST', 'includes/remove_tenant_data.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onload = function() {
                if (xhr.status === 200) {
                    Swal.fire(
                        'Removed!',
                        'The tenant has been removed and the office space is now available.',
                        'success'
                    );
                    loadPage('pages/tenantmanagement.php', 'content', { currentTarget: document.getElementById('tenantmanagementLink') });
                } else {
                    Swal.fire(
                        'Error!',
                        'There was an error removing the tenant.',
                        'error'
                    );
                }
            };
            xhr.send('tenant_id=' + tenantID);
        } else {
            // If the Tenant cancels, show a cancellation message
            Swal.fire(
                'Cancelled',
                'The tenant was not removed.',
                'info'
            );
        }
    });
}