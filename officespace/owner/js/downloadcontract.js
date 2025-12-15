function downloadTenantContract(button) {
    // Get the Tenant ID from the button's data attributes
    const TenantId = button.getAttribute('data-Tenant-id');

    // Show SweetAlert confirmation dialog
    Swal.fire({
        title: 'Confirm Download',
        text: `Are you sure you want to download the contract for this Tenant?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Download',
        cancelButtonText: 'Cancel',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            // If the Tenant confirms, send Tenant ID to the server for PDF generation
            var xhr = new XMLHttpRequest();
            xhr.open('POST', 'includes/generate_contract.php', true);
            xhr.setRequestHeader('Content-Type', 'application/json');
            xhr.responseType = 'blob';  // Important: Handle the response as binary (PDF)

            xhr.onload = function () {
                if (xhr.status === 200) {
                    const contentDisposition = xhr.getResponseHeader('Content-Disposition');
                    let filename = 'Contract.pdf'; // Default filename
                    if (contentDisposition) {
                        const matches = /filename="(.+)"/.exec(contentDisposition);
                        if (matches && matches[1]) filename = matches[1];
                    }
            
                    const blob = xhr.response;
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.style.display = 'none';
                    a.href = url;
                    a.download = filename;
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(url);
            
                    Swal.fire(
                        'Downloaded!',
                        'The contract has been downloaded.',
                        'success'
                    );
                } else {
                    Swal.fire(
                        'Error!',
                        'There was an error generating the contract.',
                        'error'
                    );
                }
            };
            

            // Send TenantId to the server
            xhr.send(JSON.stringify({ TenantId }));
        } else {
            // If the Tenant cancels, show cancellation message
            Swal.fire(
                'Cancelled',
                'The contract was not downloaded.',
                'info'
            );
        }
    });
}
