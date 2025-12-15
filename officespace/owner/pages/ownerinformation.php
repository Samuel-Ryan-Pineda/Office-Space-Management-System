<?php
// Include the database connection
include '../includes/database.php';

// Fetch the owner data from the database with id = 1
$query = "SELECT * FROM Owner WHERE Owner_id = 1 LIMIT 1";
$result = mysqli_query($db_connection, $query);

// Check if the owner exists
if (mysqli_num_rows($result) > 0) {
    $owner = mysqli_fetch_assoc($result);
    $profileImage = $owner['Profile_Image']; // Path to the profile image
    $lastName = $owner['LastName'];
    $firstName = $owner['FirstName'];
    $middleName = $owner['MiddleName'];
    $ownerAddress = $owner['OwnerAddress'];
    $buildingOwnershipName = $owner['Building_Ownership_Name'];
    $buildingLocation = $owner['Building_Location'];
    $nationality = $owner['Nationality'];
    $phone = $owner['Phone'];
    $email = $owner['Email'];
} else {
    // Default values if no owner found (although there should always be one)
    $profileImage = '';
    $lastName = '';
    $firstName = '';
    $middleName = '';
    $ownerAddress = '';
    $buildingOwnershipName = '';
    $buildingLocation = '';
    $nationality = '';
    $phone = '';
    $email = '';
}
?>


<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        .ownerCardForm {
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

        input[type="text"], input[type="email"], input[type="date"], input[type="number"], input[type="file"] {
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

        .uploadProfileBtn, .editOwnerBtn, .saveChangesBtn, .cancelOwnerBtn {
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

        .editOwnerBtn {
            background-color: #1807c4;
            color: white;
        }

        .saveChangesBtn {
            background-color: #00AB66;
            color: white;
        }

        .cancelOwnerBtn {
            background-color: #e8e8e8;
            color: black;
        }

        .uploadProfileBtn:hover, .editOwnerBtn:hover, .saveChangesBtn:hover, .cancelOwnerBtn:hover {
            background-color: #004085;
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

        .profile-image {
            width: 120px;
            height: 120px;
            background-color: #f0f0f0;
            background-size: cover;
            background-position: center;
            border-radius: 50%;
            margin: 0 auto 10px;
        }

        .editOwnerBtn, .saveChangesBtn {
            margin-left: 20px;
        }

        input[readonly] {
            border: none; 
            background-color: #e8e8e8; 
        }

        button[disabled] {
            opacity: 0.5; 
            cursor: not-allowed; 
        }
    </style>
</head>
<body>
<div class="text">Owner Information</div>
<div class="ownerCardForm">
    <!-- Profile Image Upload Section -->
    <div class="left-column">
        <!-- Check if a profile image exists and display it -->
        <?php
            // If the image path starts with ../, remove it to avoid issues
            if (strpos($profileImage, '../img/') === 0) {
                // Remove the first three characters ('../')
                $profileImage = substr($profileImage, 3);
            }
        ?>
        <div id="profileImage" class="profile-img-placeholder" style="background-image: url('<?php echo $profileImage; ?>');"></div>
        <input type="file" id="fileInput" name="profile_image" accept="image/*" style="display: none;" onchange="displayImage(event)">
        <button type="button" class="uploadProfileBtn" id="uploadImageBtn" onclick="uploadImage()" disabled>Upload Image</button>
    </div>


    <div class="right-column">
        <form id="ownerForm" action="includes/save_owner_data.php" method="POST" enctype="multipart/form-data">
            <div class="form-row">
                <div class="form-group">
                    <label for="lastName" class="form-label">Last Name</label>
                    <input type="text" id="lastName" name="LastName" value="<?php echo $lastName; ?>" placeholder="Ex. Dela Cruz" readonly required>
                </div>
                <div class="form-group">
                    <label for="firstName" class="form-label">First Name</label>
                    <input type="text" id="firstName" name="FirstName" value="<?php echo $firstName; ?>" placeholder="Ex. Juan" readonly required>
                </div>
                <div class="form-group">
                    <label for="middleName" class="form-label">Middle Initial</label>
                    <input type="text" id="middleName" name="MiddleName" value="<?php echo $middleName; ?>" placeholder="Ex. A." readonly>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="ownerAddress" class="form-label">Address</label>
                    <input type="text" id="ownerAddress" name="OwnerAddress" value="<?php echo $ownerAddress; ?>" placeholder="Ex. Sumacab, Cabanatuan City, Nueva Ecija" readonly required>
                </div>
                <div class="form-group">
                    <label for="nationality" class="form-label">Nationality</label>
                    <input type="text" id="nationality" name="Nationality" value="<?php echo $nationality; ?>" placeholder="Ex. Filipino" readonly>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="Email" value="<?php echo $email; ?>" placeholder="Ex. juan.delacruz@gmail.com" readonly required>
                </div>
                <div class="form-group">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" id="phone" name="Phone" value="<?php echo $phone; ?>" placeholder="Ex. 0961-234-5678" readonly required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="buildingOwnershipName" class="form-label">Building Ownership Name</label>
                    <input type="text" id="buildingOwnershipName" name="Building_Ownership_Name" value="<?php echo $buildingOwnershipName; ?>" placeholder="Ex. XYZ Corp." readonly>
                </div>
                <div class="form-group">
                    <label for="buildingLocation" class="form-label">Building Location</label>
                    <input type="text" id="buildingLocation" name="Building_Location" value="<?php echo $buildingLocation; ?>" placeholder="#111 Bangad, Cabanatuan City, Nueva Ecija" readonly>
                </div>
            </div>
            
            <div class="profile-img-container">
                <button type="button" id="cancelBtn" class="cancelOwnerBtn" onclick="cancelEdit()" disabled>Cancel</button>
                <button type="button" id="editBtn" class="editOwnerBtn" onclick="editOwner()">Edit Information</button>
                <button type="button" id="saveBtn" class="saveChangesBtn" style="display: none;" onclick="saveChanges(event)">Save Changes</button>
            </div>

        </form>
    </div>
</div>

</body>
</html>
