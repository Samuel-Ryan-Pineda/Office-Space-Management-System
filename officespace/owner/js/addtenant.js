// Clear the data inserted into the form
function clearForm() {
    document.getElementById("addTenantForm").reset();
    const profileImage = document.getElementById("profileImage");
    profileImage.style.backgroundImage = ''; 
    profileImage.className = "profile-img-placeholder"; 
}

function uploadImage() {
    document.getElementById('fileInput').click();
}

function displayImage(event) {
    const file = event.target.files[0];
    const reader = new FileReader();
    reader.onload = function () {
        document.getElementById('profileImage').style.backgroundImage = `url(${reader.result})`;
    };
    reader.readAsDataURL(file);
}

function getElementValue(id) {
    const element = document.getElementById(id);
    if (!element) {
        console.error(`Element with ID "${id}" not found`);
        return ''; 
    }
    return element.value;
}

function confirmAddTenant() {
    setTimeout(function() {
        console.log("confirmAddTenant function is called");

        try {
            const lastName = getElementValue("lastName");
            const firstName = getElementValue("firstName");
            const middleName = getElementValue("middleName");
            const tenantAddress = getElementValue("tenantAddress");
            const nationality = getElementValue("nationality"); 
            const email = getElementValue("email");
            const phone = getElementValue("phone");
            const officeSpaceID = getElementValue("officeSpaceID");
            const startDate = getElementValue("startDate");
            const endDate = getElementValue("endDate");

            // Check if all required fields are filled
            if (!officeSpaceID || !lastName || !firstName || !tenantAddress || !nationality || !email || !phone || !startDate || !endDate) {
                Swal.fire('Error!', 'Please fill out all required fields.', 'error');
                return;
            }

            // Check if email or phone already exists before proceeding to the confirmation
            const emailCheck = checkEmailExists(email);
            const phoneCheck = checkPhoneExists(phone);

            if (emailCheck || phoneCheck) {
                let errorMessage = '';
                if (emailCheck) {
                    errorMessage = 'The email address already exists in the database.';
                }
                if (phoneCheck) {
                    errorMessage += (errorMessage ? ' ' : '') + 'The phone number already exists in the database.';
                }

                Swal.fire('Error!', errorMessage, 'error');
                return; // Stop the process if there's a validation error
            }

            // Proceed to confirmation dialog
            Swal.fire({
                title: 'Are you sure?',
                text: 'Do you want to add this tenant to the database?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, add tenant!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append("LastName", lastName);
                    formData.append("FirstName", firstName);
                    formData.append("MiddleName", middleName);
                    formData.append("TenantAddress", tenantAddress);
                    formData.append("Nationality", nationality); 
                    formData.append("Email", email);
                    formData.append("Phone", phone);
                    formData.append("Office_Space_ID", officeSpaceID);
                    formData.append("Start_Date", startDate);
                    formData.append("End_Date", endDate);

                    const fileInput = document.getElementById("fileInput");
                    if (fileInput.files.length > 0) {
                        formData.append("profileImage", fileInput.files[0]);
                    }

                    const xhr = new XMLHttpRequest();
                    xhr.open("POST", "includes/add_tenant_data.php", true);
                    xhr.onload = function () {
                        const response = JSON.parse(xhr.responseText);
                        if (response.status === "success") {
                            Swal.fire('Success!', response.message, 'success');
                            clearForm();
                            loadPage('pages/tenantmanagement.php', 'content', { currentTarget: document.getElementById('tenantmanagementLink') });
                        } else {
                            Swal.fire('Error!', response.message, 'error');
                        }
                    };
                    xhr.send(formData);
                }
            });
        } catch (error) {
            Swal.fire('Error!', error.message, 'error');
        }
    }, 200); // Delay for 100ms
}

// Helper function to check if email exists in the database
function checkEmailExists(email) {
    let exists = false;
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "includes/check_email.php", false); // synchronous request for validation
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onload = function () {
        const response = JSON.parse(xhr.responseText);
        exists = response.exists; // Assume response contains { exists: true/false }
    };
    xhr.send("email=" + encodeURIComponent(email));
    return exists;
}

// Helper function to check if phone exists in the database
function checkPhoneExists(phone) {
    let exists = false;
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "includes/check_phone.php", false); // synchronous request for validation
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onload = function () {
        const response = JSON.parse(xhr.responseText);
        exists = response.exists; // Assume response contains { exists: true/false }
    };
    xhr.send("phone=" + encodeURIComponent(phone));
    return exists;
}

// Ensure DOM is fully loaded
document.addEventListener('DOMContentLoaded', function () {
    const addTenantButton = document.getElementById('addTenantButton');
    if (addTenantButton) {
        addTenantButton.addEventListener('click', confirmAddTenant);
    }
});
