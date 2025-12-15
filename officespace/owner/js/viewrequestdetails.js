function viewDetails(requestId) {
    // Use AJAX to fetch the details of the request
    fetch(`includes/get_request_details.php?id=${requestId}`)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                Swal.fire('Error', data.error, 'error');
            } else {
                // Display the request details using SweetAlert
                Swal.fire({
                    title: 'Request Details',
                    html: `
                        <div style="text-align: left; padding: 0 50px;">
                            <strong>Tenant Name:</strong> ${data.TenantName} <br>
                            <strong>Office Space Number:</strong> ${data.Office_Space_ID} <br>
                            <strong>Description:</strong> ${data.Description} <br>
                            <strong>Type:</strong> ${data.Type} <br>
                            <strong>Priority:</strong> ${data.Priority} <br>
                            <strong>Status:</strong> ${data.Status} <br>
                            <strong>Request Date:</strong> ${data.Request_Date} <br>
                            <strong>Resolution Date:</strong> ${data.Resolution_Date ? data.Resolution_Date : 'Not Resolved Yet'} <br>
                        </div>
                    `,
                    confirmButtonText: 'Close'
                });
            }
        })
        .catch(error => {
            console.error('Error fetching request details:', error);
            Swal.fire('Error', 'There was an error fetching the details.', 'error');
        });
}
