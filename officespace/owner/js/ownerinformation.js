// Function to enable form fields for editing
function editOwner() {
    document.querySelectorAll('input').forEach(input => input.removeAttribute('readonly'));
    document.getElementById('uploadImageBtn').disabled = false;
    document.getElementById('cancelBtn').disabled = false;

    // Show Save button, hide Edit button
    document.getElementById('editBtn').style.display = 'none';
    document.getElementById('saveBtn').style.display = 'inline-block';
    // Reset any other non-edit styles
    document.querySelectorAll('input').forEach(input => {
        input.style.backgroundColor = '#fff'; // Optional: ensure background is transparent
        input.style.setProperty('background-color', '#fff', 'important');
    });
}

// Function to cancel editing, reset form to read-only
function cancelEdit() {
    // Set all input fields to readonly
    document.querySelectorAll('input').forEach(input => input.setAttribute('readonly', true));
    document.getElementById('uploadImageBtn').disabled = true;
    document.getElementById('cancelBtn').disabled = true;

    // Hide Save button, show Edit button
    document.getElementById('editBtn').style.display = 'inline-block';
    document.getElementById('saveBtn').style.display = 'none';

    // Reset input styles
    document.querySelectorAll('input').forEach(input => {
        input.style.backgroundColor = '#e8e8e8'; // Optional: reset input background color
        input.style.setProperty('background-color', '#e8e8e8', 'important');
    });

    // Reload the page content
    loadPage('pages/ownerinformation.php', 'content', { currentTarget: document.getElementById('ownerinformationLink') });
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

// Function to handle saving changes for the owner information
function saveChanges(event) {
    if (event) {
        event.preventDefault();  // Prevent form submission to handle confirmation first
    }

    setTimeout(function() {
        console.log("saveChanges function is called");

        try {
            const lastName = getElementValue("lastName");
            const firstName = getElementValue("firstName");
            const middleName = getElementValue("middleName");
            const ownerAddress = getElementValue("ownerAddress");
            const nationality = getElementValue("nationality"); 
            const email = getElementValue("email");
            const phone = getElementValue("phone");
            const buildingOwnershipName = getElementValue("buildingOwnershipName");
            const buildingLocation = getElementValue("buildingLocation");

            // Check if all required fields are filled
            if (!lastName || !firstName || !ownerAddress || !nationality || !email || !phone) {
                Swal.fire('Error!', 'Please fill out all required fields.', 'error');
                return;
            }

            // Proceed to confirmation dialog
            Swal.fire({
                title: 'Are you sure?',
                text: 'Do you want to save the changes?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, save it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append("LastName", lastName);
                    formData.append("FirstName", firstName);
                    formData.append("MiddleName", middleName);
                    formData.append("OwnerAddress", ownerAddress);
                    formData.append("Nationality", nationality); 
                    formData.append("Email", email);
                    formData.append("Phone", phone);
                    formData.append("Building_Ownership_Name", buildingOwnershipName);
                    formData.append("Building_Location", buildingLocation);

                    // Include the profile image if available
                    const fileInput = document.getElementById("fileInput");
                    if (fileInput.files.length > 0) {
                        formData.append("profileImage", fileInput.files[0]);
                    }

                    const xhr = new XMLHttpRequest();
                    xhr.open("POST", "includes/save_owner_data.php", true);
                    xhr.onload = function () {
                        const response = JSON.parse(xhr.responseText);
                        if (response.status === "success") {
                            Swal.fire('Success!', response.message, 'success');
                            // Optionally reset the form and hide the buttons
                            cancelEdit();  // Reset the form back to read-only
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

// Helper function to get the value of a form element
function getElementValue(id) {
    const element = document.getElementById(id);
    return element ? element.value.trim() : '';
}


// Attach event listener after the DOM is loaded or after dynamic content is loaded
$(document).ready(function() {
    // Ensure content is loaded first
    $("#someContainer").load("ownerinformation.php", function() {
        // Now that the content is loaded, try finding the Save button
        const saveBtn = document.getElementById('saveBtn');
        if (saveBtn) {
            // Add event listener to the save button
            saveBtn.addEventListener('click', saveChanges);
        } else {
            console.error('Save button not found after dynamic content load.');
        }
    });
});
