function downloadInvoice(button) {
    console.log('Download button clicked');
    const invoiceId = button.getAttribute('data-invoice-id');
    console.log('Invoice ID:', invoiceId);

    Swal.fire({
        title: 'Confirm Download',
        text: `Are you sure you want to download the invoice?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Download',
        cancelButtonText: 'Cancel',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            var xhr = new XMLHttpRequest();
            xhr.open('POST', 'includes/download_invoice.php', true);
            xhr.setRequestHeader('Content-Type', 'application/json');
            xhr.responseType = 'blob';  // Important: Handle the response as binary (PDF)

            xhr.onload = function () {
                if (xhr.status === 200) {
                    const contentDisposition = xhr.getResponseHeader('Content-Disposition');
                    let filename = 'Invoice.pdf'; // Default filename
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
                        'The invoice has been downloaded.',
                        'success'
                    );
                } else {
                    Swal.fire(
                        'Error!',
                        'There was an error generating the invoice.',
                        'error'
                    );
                }
            };
            

            // Send TenantId to the server
            xhr.send(JSON.stringify({ invoiceId }));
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
