var updateTenantModal, updateTenantForm, closeButton, saveChangesButton;

document.addEventListener('DOMContentLoaded', function() {
    // Call the initializeUpdateTenantModal function after the DOM has loaded
    initializeUpdateTenantModal();
});

// Function to initialize the modal elements (for validation and setup)
function initializeUpdateTenantModal() {
    updateTenantModal = document.getElementById("updateTenantModal");
    updateTenantForm = document.getElementById("updateTenantForm");
    closeButton = document.getElementById("closeButton");
    saveChangesButton = document.getElementById("saveChangesButton");

    // Check if modal, form, or cancel button are missing
    if (!updateTenantModal || !updateTenantForm || !closeButton || !saveChangesButton) {
        return;  // Exit if modal/form/cancel button elements are missing
    }
}

// Handle save changes without reloading the page
function handleSaveChanges(event) {
    event.preventDefault();

    var form = document.getElementById('updateTenantForm');
    var requiredFields = form.querySelectorAll('[required]');
    var isValid = true;

    requiredFields.forEach(function(field) {
        if (!field.value.trim()) {
            isValid = false;
            field.classList.add('is-invalid');
        } else {
            field.classList.remove('is-invalid');
        }
    });

    if (!isValid) {
        closeUpdateTenantModal(); // Close the update modal
        Swal.fire({
            title: 'Error!',
            text: 'Please fill in all required fields.',
            icon: 'error',
            confirmButtonText: 'OK'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('updateTenantModal').style.display = 'block'; // Reopen the update modal
            }
        });
        return false;
    }

    var formData = new FormData(form);

    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'includes/update_tenant_data.php', true);
    xhr.onload = function() {
        closeUpdateTenantModal(); // Close the update modal

        if (xhr.status === 200) {
            console.log('Tenant updated successfully.');
            
            Swal.fire({
                title: 'Success!',
                text: 'Tenant updated successfully.',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then((result) => {
                if (result.isConfirmed) {
                    const tenantManagementLink = document.getElementById('tenantmanagementLink');
                    if (tenantManagementLink) {
                        loadPage('pages/tenantmanagement.php', 'content', { currentTarget: tenantManagementLink });
                    } else {
                        console.error("tenantmanagementLink element not found.");
                    }
                }
            });
        } else {
            console.error('Failed to update tenant.');
            Swal.fire({
                title: 'Error!',
                text: 'Failed to update tenant. Please try again.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    };
    xhr.send(formData);

    return false;
}

// Function to initialize and open the update modal with data
function updateTenant(button) {
    // Get tenant data from the button attributes
    var tenantID = button.getAttribute('data-tenant-id');
    var lastName = button.getAttribute('data-lastname');
    var firstName = button.getAttribute('data-firstname');
    var middleName = button.getAttribute('data-middlename');
    var tenantAddress = button.getAttribute('data-tenantaddress');
    var nationality = button.getAttribute('data-nationality');
    var email = button.getAttribute('data-email');
    var phone = button.getAttribute('data-phone');
    var officeSpaceID = button.getAttribute('data-office-space-id');
    var startDate = button.getAttribute('data-start-date');
    var endDate = button.getAttribute('data-end-date');

    // Populate the fields with the tenant's data
    document.getElementById('updateTenantID').value = tenantID;
    document.getElementById('updateLastName').value = lastName;
    document.getElementById('updateFirstName').value = firstName;
    document.getElementById('updateMiddleName').value = middleName;
    document.getElementById('updateTenantAddress').value = tenantAddress;
    document.getElementById('updateNationality').value = nationality;
    document.getElementById('updateEmail').value = email;
    document.getElementById('updatePhone').value = phone;
    document.getElementById('updateStartDate').value = startDate;
    document.getElementById('updateEndDate').value = endDate;

    // Open the modal
    document.getElementById('updateTenantModal').style.display = 'block';

    // Get the save changes button
    var saveChangesButton = document.getElementById('saveChangesButton');

    // Attach the handleSaveChanges function to the save changes button's click event
    if (saveChangesButton) {
        saveChangesButton.addEventListener('click', handleSaveChanges);
    } else {
        console.error("Save Changes button not found.");
    }

    // Fetch the tenant's current office space and populate the dropdown
    var currentSpaceSelect = document.getElementById('updateOfficeSpaceID');

    // Ensure the current office space is not duplicated every time the modal opens
    currentSpaceSelect.innerHTML = ''; // Clear previous options

    // Add the current space as the first option
    currentSpaceSelect.innerHTML += `<option value="${officeSpaceID}" selected>${officeSpaceID} - Current Space</option>`;

    // Add available spaces to the dropdown (excluding the current one)
    fetchAvailableSpaces(currentSpaceSelect, officeSpaceID);
}

function fetchAvailableSpaces(selectElement, currentOfficeSpaceID) {
    // Send an AJAX request to get available office spaces
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'includes/get_available_office_space.php?exclude=' + currentOfficeSpaceID, true);
    xhr.onload = function() {
        if (xhr.status === 200) {
            var availableSpaces = JSON.parse(xhr.responseText);
            availableSpaces.forEach(function(space) {
                // Add available spaces excluding the current space
                selectElement.innerHTML += `<option value="${space.Office_Space_ID}">${space.Office_Space_ID} - ${space.Floor_Number} - Available</option>`;
            });
        }
    };
    xhr.send();
}

// Function to close the modal
function closeUpdateTenantModal() {
    const modal = document.getElementById('updateTenantModal');
    if (modal) {
        modal.style.display = 'none';  // Hide the modal
    } else {
        console.error("Update Tenant Modal is not found.");
    }
}

window.onclick = function(event) {
    const modal = document.getElementById('updateTenantModal');
    if (event.target == modal) {
        closeUpdateTenantModal();
    }
};

// Function to clear the form
function clearUpdateForm() {
    document.getElementById('updateTenantForm').reset();
}

// Function to load content dynamically without reloading the entire page
function loadPage(url, content, event) {
    var xhr = new XMLHttpRequest();
    xhr.open('GET', url, true);
    xhr.onload = function() {
        if (xhr.status === 200) {
            document.getElementById(content).innerHTML = xhr.responseText;

            // Ensure event.currentTarget is valid
            if (event && event.currentTarget) {
                event.currentTarget.classList.add('active');
            } else {
                console.error('Event target is not available.');
            }            
        } else {
            console.error('Failed to load page content.');
        }
    };
    xhr.send();
}