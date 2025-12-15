
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        .addTenantCardForm {
            width: 85%;
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            margin: 20px auto;
            display: flex;
            padding: 30px;
            font-size: 13px;
        }

        .left-column {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-right: 20px;
        }

        .right-column {
            flex: 4;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding-right: 50px;
        }

        .card-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        .form-field {
            margin-bottom: 15px;
        }

        .input-group {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
        }

        .input-group div {
            display: flex;
            flex-direction: column;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 10px;
        }

        input[type="text"], input[type="email"], input[type="date"], input[type="number"] {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .profile-img-placeholder {
            width: 155px;
            height: 155px;
            background-color: #555;
            border-radius: 10px;
            margin-bottom: 15px;
            background-size: cover; 
            background-position: center; 
        }

        .uploadProfileBtn, .addTenantBtn {
            padding: 10px;
            border: none;
            border-radius: 5px;
            width: 100%;
            cursor: pointer;
        }

        .uploadProfileBtn {
            background-color: #0056b3;
            color: white;
            width: 155px;
        }

        .clearTenantFormBtn {
            border-radius: 5px;
            background-color: #e8e8e8;
            color: black;
            margin-right: 20px;
            border: 1px solid #000;
        }

        .clearTenantFormBtn:hover {
            background-color: #d0d0d0;
        }

        .addTenantBtn {
            background-color: #1807c4;
            color: white;
        }

        .uploadProfileBtn:hover {
            background-color: #004085;
        }

        .addTenantBtn:hover {
            background-color: #1D0FAA;
        }

        .form-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .form-row > div {
            flex: 1;
            margin-right: 20px;
        }

        .form-row > div:last-child {
            margin-right: 0;
        }

        .profile-img-container {
            display: flex;
            justify-content: flex-end;
            margin-top: 30px;
        }

        .profile-img-container button {
            width: 120px;
        }

        .form-row div input {
            height: 40px;
            font-size: 14px;
        }

        .form-group input, .form-group select {
            display: block;
            width: 100%;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            line-height: 1.5;
            color: #495057;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .form-group input:focus, .form-group select:focus {
            color: #495057;
            background-color: #fff;
            border-color: #80bdff;
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }


        .profile-image {
            width: 120px;
            height: 120px;
            background-color: #f0f0f0;
            background-size: cover;
            background-position: center;
            border-radius: 50%;
            margin: 0 auto 10px;
        }

        /* Style for the container of cards */
        .card-container {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 20px;
            max-width: 85%;
            margin: 20px auto;
        }

        /* Grid layout for 4 columns */
        .tenant-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr); /* 4 equal columns */
            gap: 20px;
            width: 100%;
        }

        /* Style for tenant details container */
        /* Style for tenant card */
        .tenant-card {
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            padding: 20px !important;
            width: 100%;
            border-radius: 15px;
            display: flex;
            flex-direction: column;
        }

        /* Style for tenant name */
        .tenant-card h4 {
            font-size: 16px;
            margin-bottom: 2px;
            text-align: center; /* Ensures the name is centered */
        }

        .tenant-card h5 {
            font-size: 14px;
            margin-bottom: 10px;
            color: #1807c4 !important;
            text-align: center; /* Ensures the name is centered */
        }

        /* Profile image style */
        .profile-image {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background-size: cover;
            background-position: center;
            margin-bottom: 10px;
        }

        /* Align other details to the left */
        .tenant-card p {
            font-size: 13px;
            margin: 5px 0;
            text-align: left;  /* Aligns the text to the left for the details */
        }

        /* Container for the buttons */
        .button-container {
            display: flex;
            justify-content: flex-end;
            margin-top: auto;
            padding-top: 15px;
        }

        /* Style for the update button */
        .update-tenant-btn {
            background-color: #047bff; /* Light blue background */
            color: white; /* White text */
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
            margin-right: 10px; /* Add some space between the buttons */
        }

        /* Hover effect for the update button */
        .update-tenant-btn:hover {
            background-color: #0158b9; /* Darker blue */
        }

        /* Style for the remove button */
        .remove-tenant-btn {
            background-color: #d9534f; /* Red background */
            color: white; /* White text */
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
        }

        /* Hover effect for the remove button */
        .remove-tenant-btn:hover {
            background-color: #c9302c; /* Darker red */
        }

        .swal2-container {
            z-index: 10000 !important;
        }
    </style>
</head>
<body>

<div class="text">Tenant Management</div>

<div class="addTenantCardForm">
    <!-- Profile Image Upload Section -->
    <div class="left-column">
        <div id="profileImage" class="profile-img-placeholder"></div>
        <input type="file" id="fileInput" accept="image/*" style="display: none;" onchange="displayImage(event)">
        <button type="button" class="uploadProfileBtn" onclick="uploadImage()">Upload Image</button>
    </div>

    <div class="right-column">
        <form id="addTenantForm" action="add_tenant_data.php" method="POST" enctype="multipart/form-data">
            <!-- Name Fields -->
            <div class="form-row">
                <div class="form-group">
                    <label for="lastName" class="form-label">Last Name</label>
                    <input type="text" id="lastName" name="LastName" placeholder="Ex. Dela Cruz" required>
                </div>
                <div class="form-group">
                    <label for="firstName" class="form-label">First Name</label>
                    <input type="text" id="firstName" name="FirstName" placeholder="Ex. Juan" required>
                </div>
                <div class="form-group">
                    <label for="middleName" class="form-label">Middle Initial</label>
                    <input type="text" id="middleName" name="MiddleName" placeholder="Ex. A.">
                </div>
            </div>

            <!-- Email and Phone -->
            <div class="form-row">
                <div class="form-group">
                    <label for="TenantAddress" class="form-label">Address</label>
                    <input type="text" id="tenantAddress" name="TenantAddress" placeholder="Ex. Sumacab, Cabanatuan City, Nueva Ecija" required>
                </div>
                <div class="form-group">
                    <label for="Nationality" class="form-label">Nationality</label>
                    <input type="text" id="nationality" name="Nationality" placeholder="Ex. Filipino" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="Email" placeholder="Ex. juan.delacruz@gmail.com" required>
                </div>
                <div class="form-group">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" id="phone" name="Phone" placeholder="Ex. 0961-234-5678" required>
                </div>
            </div>

            <!-- Office Space, Start Date, End Date -->
            <div class="form-row">
                <div class="form-group">
                    <label for="officeSpaceID" class="form-label">Office Space No.</label>
                    <select id="officeSpaceID" name="Office_Space_ID" required>
                        <?php
                        include_once '../includes/database.php';
                        $query = "SELECT Office_Space_ID, Floor_Number FROM office_space WHERE Availability_Status = 'available'";
                        $result = mysqli_query($db_connection, $query);
                        if ($result) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo '<option value="' . htmlspecialchars($row['Office_Space_ID']) . '">' . htmlspecialchars($row['Office_Space_ID']) . ' - ' . htmlspecialchars($row['Floor_Number']) . '</option>';
                            }
                        } else {
                            echo '<option value="">No available office spaces</option>';
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="startDate" class="form-label">Start Date</label>
                    <input type="date" id="startDate" name="Start_Date" required>
                </div>
                <div class="form-group">
                    <label for="endDate" class="form-label">End Date</label>
                    <input type="date" id="endDate" name="End_Date" required>
                </div>
            </div>

            <div class="profile-img-container">
                <button type="button" class="clearTenantFormBtn" onclick="clearForm()">Clear</button>
                <button type="button" class="addTenantBtn" onclick="confirmAddTenant()">Submit</button>
            </div>
        </form>
    </div>
</div>

<!-- Below the form, add the tenant information cards -->
<div class="card-container" id="tenantCardsContainer">
    <?php
    // Include database configuration file
    include_once '../includes/database.php';

    // Ensure database connection is established
    if (!$db_connection) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    // Proceed with the tenant query if connection is successful
    $query = "SELECT t.Profile_Image, t.LastName, t.FirstName, t.MiddleName, t.TenantAddress, t.Nationality, t.Email, t.Phone, os.Office_Space_ID, l.Start_Date, l.End_Date, t.Tenant_ID
              FROM Tenant t
              JOIN Lease l ON t.Tenant_ID = l.Tenant_ID
              JOIN office_space os ON l.Office_Space_ID = os.Office_Space_ID
              WHERE t.Role = 'tenant'
              ORDER BY os.Office_Space_ID ASC";  // Sort tenants by Office Space ID

    $result = mysqli_query($db_connection, $query);

    if ($result) {
        echo '<div class="tenant-grid">';
        while ($row = mysqli_fetch_assoc($result)) {
            // Get the profile image, if not available, set a default
            $profileImage = $row['Profile_Image'] ? htmlspecialchars($row['Profile_Image']) : 'img/default-image.jpg';

            // If the image path starts with ../, remove it to avoid issues
            if (strpos($profileImage, '../') === 0) {
                // Remove the first three characters ('../')
                $profileImage = substr($profileImage, 3);
            }

            // Correctly display the profile image in the background of the div
            echo '<div class="tenant-card">';
            echo '<div class="profile-image" style="background-image: url(\'' . $profileImage . '\');"></div>';
            echo '<h4>' . htmlspecialchars($row['FirstName']) . ' ' . htmlspecialchars($row['MiddleName']) . ' ' . htmlspecialchars($row['LastName']). '</h4>';
            echo '<h5>Space No: ' . htmlspecialchars($row['Office_Space_ID']) . '</h5>';
            echo '<p>Address: <b>' . htmlspecialchars($row['TenantAddress']) . '</b></p>';
            echo '<p>Nationality: <b>' . htmlspecialchars($row['Nationality']) . '</b></p>';
            echo '<p>Email: <b>' . htmlspecialchars($row['Email']) . '</b></p>';
            echo '<p>Phone: <b>' . htmlspecialchars($row['Phone']) . '</b></p>';
            echo '<p>Lease Start: <b>' . htmlspecialchars($row['Start_Date']) . '</b></p>';
            echo '<p>Lease End: <b>' . htmlspecialchars($row['End_Date']) . '</b></p>';

            // Container for buttons
            echo '<div class="button-container">';
            echo '<button class="update-tenant-btn" 
            data-tenant-id="' . $row['Tenant_ID'] . '" 
            data-lastname="' . htmlspecialchars($row['LastName']) . '" 
            data-firstname="' . htmlspecialchars($row['FirstName']) . '" 
            data-middlename="' . htmlspecialchars($row['MiddleName']) . '" 
            data-tenantaddress="' . htmlspecialchars($row['TenantAddress']) . '"
            data-nationality="' . htmlspecialchars($row['Nationality']) . '"  
            data-email="' . htmlspecialchars($row['Email']) . '" 
            data-phone="' . htmlspecialchars($row['Phone']) . '" 
            data-office-space-id="' . htmlspecialchars($row['Office_Space_ID']) . '" 
            data-start-date="' . htmlspecialchars($row['Start_Date']) . '" 
            data-end-date="' . htmlspecialchars($row['End_Date']) . '"
            onclick="updateTenant(this)">
            Update
            </button>';
            echo '<button class="remove-tenant-btn" data-tenant-id="' . $row['Tenant_ID'] . '" onclick="removeTenant(this)">Remove</button>';
            echo '</div>';
            echo '</div>';
        }
        echo '</div>';
    } else {
        echo "Error in query: " . mysqli_error($db_connection);
    }
    ?>
</div>


<!-- Update Tenant Modal -->
<div id="updateTenantModal" style="display: none; position: fixed;  top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 9999;">
    <div class="addTenantCardForm" style="width: 800px; margin: 50px auto; position: relative; background: #fff; padding: 20px; border-radius: 10px; top: 130px; ">
        <!-- Close Button -->
        <button id="closeButton" style="position: absolute; top: 10px; right: 10px; background: none; border: none; font-size: 20px; cursor: pointer;" onclick="closeUpdateTenantModal()">×</button>

        <!-- Form Section -->
        <div class="right-column">
            <form id="updateTenantForm" action="includes/update_tenant_data.php" method="POST">
                <input type="hidden" id="updateTenantID" name="Tenant_ID">

                <div class="form-row">
                    <div class="form-group">
                        <label for="updateLastName" class="form-label">Last Name</label>
                        <input type="text" id="updateLastName" name="LastName" required>
                    </div>
                    <div class="form-group">
                        <label for="updateFirstName" class="form-label">First Name</label>
                        <input type="text" id="updateFirstName" name="FirstName" required>
                    </div>
                    <div class="form-group">
                        <label for="updateMiddleName" class="form-label">Middle Name</label>
                        <input type="text" id="updateMiddleName" name="MiddleName">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="updateTenantAddress" class="form-label">Address</label>
                        <input type="text" id="updateTenantAddress" name="TenantAddress" required>
                    </div>
                    <div class="form-group">
                        <label for="updateNationality" class="form-label">Nationality</label>
                        <input type="text" id="updateNationality" name="Nationality" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="updateEmail" class="form-label">Email</label>
                        <input type="email" id="updateEmail" name="Email" required>
                    </div>
                    <div class="form-group">
                        <label for="updatePhone" class="form-label">Phone</label>
                        <input type="text" id="updatePhone" name="Phone" required>
                    </div>
                </div>


                <div class="form-row">
                    <div class="form-group">
                        <label for="updateOfficeSpaceID" class="form-label">Office Space No.</label>
                        <select id="updateOfficeSpaceID" name="Office_Space_ID" required>
                            <?php
                            // Include the tenant's current space as the first option in the dropdown
                            if (!empty($tenantCurrentOfficeSpaceID)) {
                                echo '<option value="' . htmlspecialchars($tenantCurrentOfficeSpaceID) . '" selected>' . htmlspecialchars($tenantCurrentOfficeSpaceID) . ' - Current Space</option>';
                            }

                            // Query to get available office spaces
                            $query = "SELECT Office_Space_ID, Floor_Number FROM office_space WHERE Availability_Status = 'available'";
                            $result = mysqli_query($db_connection, $query);

                            if ($result) {
                                // Add available spaces to the dropdown
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo '<option value="' . htmlspecialchars($row['Office_Space_ID']) . '">' . htmlspecialchars($row['Office_Space_ID']) . ' - ' . htmlspecialchars($row['Floor_Number']) . ' - Available</option>';
                                }
                            } else {
                                echo '<option value="">No available office spaces</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="updateStartDate" class="form-label">Start Date</label>
                        <input type="date" id="updateStartDate" name="Start_Date" required>
                    </div>
                    <div class="form-group">
                        <label for="updateEndDate" class="form-label">End Date</label>
                        <input type="date" id="updateEndDate" name="End_Date" required>
                    </div>
                </div>
                
                <div class="profile-img-container">
                    <button type="button" class="clearTenantFormBtn" onclick="clearUpdateForm()">Clear</button>
                    <button type="button" class="addTenantBtn" id="saveChangesButton">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

    
</body>
</html>