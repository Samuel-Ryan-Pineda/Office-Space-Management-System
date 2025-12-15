function resolveRequest(requestId) {
    Swal.fire({
        title: 'Mark as Resolved?',
        text: "This action will mark the request as resolved.",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, resolve it!'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('includes/resolve_request.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ id: requestId }),
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire('Resolved!', data.message, 'success').then(() => {
                        // Reload the specific page content
                        loadPage('pages/servicerequests.php', 'content', { currentTarget: document.getElementById('servicerequestsLink') });
                    });
                } else {
                    Swal.fire('Error!', data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Error!', 'An error occurred while updating the request.', 'error');
            });
        }
    });
}
