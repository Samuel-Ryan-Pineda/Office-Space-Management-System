document.addEventListener('DOMContentLoaded', function () {

    // Use event delegation to attach listeners to the parent element
    const contentContainer = document.getElementById('content');

    contentContainer.addEventListener('click', function (event) {
        const button = event.target;

        // Check if the clicked element is a 'mark-as-paid' or 'mark-as-unpaid' button
        if (button.classList.contains('mark-as-paid') || button.classList.contains('mark-as-unpaid')) {
            const invoiceId = button.getAttribute('data-id');
            const action = button.getAttribute('data-action');

            Swal.fire({
                title: 'Are you sure?',
                text: `Do you want to mark this invoice as ${action === 'mark_paid' ? 'Paid' : 'Unpaid'}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, change it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    updatePaymentStatus(invoiceId, action); // Call the function to update payment status
                }
            });
        }
    });

    // Function to update payment status and reload the page content
    function updatePaymentStatus(invoiceId, action) {
        const formData = new FormData();
        formData.append('invoice_id', invoiceId);
        formData.append('action', action);

        fetch('includes/update_payment_status.php', {
            method: 'POST',
            body: formData
        })
            .then((response) => response.json())
            .then((data) => {
                if (data.status) {
                    Swal.fire({
                        title: `Invoice ${invoiceId}`,
                        text: `Successfully marked as ${data.status}`,
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        // Reload the billing and invoicing page dynamically
                        loadPage('pages/billingandinvoicing.php', 'content', {
                            currentTarget: document.getElementById('billingandinvoicingLink'),
                        });
                    });
                } else if (data.error) {
                    Swal.fire({
                        title: 'Error!',
                        text: 'There was a problem updating the payment status.',
                        icon: 'error',
                        confirmButtonText: 'OK',
                    });
                }
            })
            .catch((error) => {
                Swal.fire({
                    title: 'Error!',
                    text: 'There was a problem updating the payment status.',
                    icon: 'error',
                    confirmButtonText: 'OK',
                });
            });
    }

    // Function to load a new page dynamically
    function loadPage(url, elementId, event) {
        let xmlhttp = new XMLHttpRequest();

        xmlhttp.onreadystatechange = function () {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                document.getElementById(elementId).innerHTML = xmlhttp.responseText;
            }
        };

        xmlhttp.open('GET', url, true);
        xmlhttp.send();

        // Update the active state of nav links
        const navLinks = document.querySelectorAll('.nav-link');
        navLinks.forEach((link) => link.classList.remove('active'));
        if (event && event.currentTarget) {
            event.currentTarget.classList.add('active');
        }
    }
});
