<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        /* General Styles */
        .container {
            width: 85%;
            margin: 20px auto;
            font-size: 13px;
        }

        .card {
            background-color: #fff;
            border-radius: 5px;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            padding: 30px;
        }

        .card-header {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .btn {
            padding: 8px 16px;
            font-size: 13px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background-color: #007bff;
            color: white;
            border: none;
        }

        .btn-danger {
            background-color: #dc3545;
            color: white;
            border: none;
        }

        .btn-success {
            background-color: #28a745;
            color: white;
            border: none;
        }

        .btn-close {
            background: none;
            border: none;
            font-size: 20px;
            color: #000;
        }

        .add-space {
            background-color: #181818;
            color: #fff;
            margin-bottom: 25px;
            padding-left: 40px;
            padding-right: 40px;
            padding-top: 10px;
            padding-bottom: 10px;
        }

        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #1807c4;
            color: #fff;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.4);
            pointer-events: auto;
            z-index: 1000;
        }

        .modal-content {
            background-color: #fefefe;
            padding: 20px;
            border: 1px solid #888;
            border-radius: 20px;
            width: 40%;
            max-width: 600px; /* Set a maximum width */
            position: absolute; /* Use absolute positioning */
            top: 50%; /* Position from the top of the screen */
            left: 50%; /* Position from the left of the screen */
            transform: translate(-50%, -50%); /* Center the modal horizontally and vertically */
            z-index: 1001;
        }

        /* Modal Form Styles */
        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: inline-block;
            margin-bottom: 0.5rem;
            font-weight: bold;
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

        .form-actions {
            margin-top: 1rem;
            text-align: right;
        }

        /* Float-end for buttons to align them at the right */
        .float-end {
            float: right;
        }

        /* Add hover effects to buttons */
        .btn:hover {
            background-color: #343a40; /* Change this color to your desired hover color */
            color: #fff;
        }

        .btn-primary:hover {
            background-color: #004085; /* Change this color to your desired hover color */
            color: #fff;
        }

        .btn-danger:hover {
            background-color: #c82333; /* Change this color to your desired hover color */
            color: #fff;
        }

        .btn-success:hover {
            background-color: #155725; /* Change this color to your desired hover color */
            color: #fff;
        }

        .add-space:hover {
            background-color: #212529; /* Change this color to your desired hover color */
            color: #fff;
        }

        .editOfficeBtn:hover {
            background-color: #004085; /* Change this color to your desired hover color */
            color: #fff;
        }

        .deleteOfficeBtn:hover {
            background-color: #c82333; /* Change this color to your desired hover color */
            color: #fff;
        }

        .available {
            color: green;
        }

        .occupied {
            color: red;
        }
    </style>
</head>
<body>

<div class="text">Space Management</div>

<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h4>
                <button type="button" class="add-space btn float-end" id="addSpaceBtn">
                    Add New Office Space
                </button>
            </h4>
        </div>
        <div class="card-body">
            <table id="myTable">
                <thead>
                    <tr>
                        <th>Office Space No.</th>
                        <th>Floor Number</th>
                        <th>Size</th>
                        <th>Monthly Rate</th>
                        <th>Availability</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    require '../includes/database.php';
                    $query = "SELECT office_space_id, floor_number, size, monthly_rate, availability_status FROM office_space";
                    $result = mysqli_query($db_connection, $query);

                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<tr>';
                            echo '<td style="text-align: left;"><b>Space No. ' . htmlspecialchars($row['office_space_id']) . '</b></td>';
                            echo '<td>' . htmlspecialchars($row['floor_number']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['size']) . '</td>';
                            echo '<td>₱' . htmlspecialchars($row['monthly_rate']) . '</td>';
                            echo '<td class="' . strtolower(htmlspecialchars($row['availability_status'])) . '">' . htmlspecialchars($row['availability_status']) . '</td>';
                            echo '<td>';
                            echo '<button class="btn btn-primary btn-sm updateSpaceBtn" data-id="' . htmlspecialchars($row['office_space_id']) . '" 
                                data-floor="' . htmlspecialchars($row['floor_number']) . '" 
                                data-size="' . htmlspecialchars($row['size']) . '" 
                                data-rate="' . htmlspecialchars($row['monthly_rate']) . '" 
                                data-availability="' . htmlspecialchars($row['availability_status']) . '">Update</button>';
                            echo ' ';
                            echo '<button class="deleteOfficeBtn btn btn-danger btn-sm" data-id="' . htmlspecialchars($row['office_space_id']) . '">Delete</button>';
                            echo '</td>';
                            echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="6">No office spaces found.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Space Modal -->
<div id="addSpaceModal" class="modal">
    <div class="modal-content">
        <h2>Add New Office Space</h2><br><br>
        <form id="addSpaceForm">
            <div class="form-group">
                <label for="officeSpaceID">Office Space Number</label>
                <input type="number" id="officeSpaceID" name="officeSpaceID" placeholder="Ex. 1" style="width: 100%;" required>
            </div>
            <div class="form-group">
                <label for="floorNumber">Floor Number</label>
                <input type="text" id="floorNumber" name="floorNumber" placeholder="Ex. Floor 1" style="width: 100%;" required>
            </div>
            <div class="form-group">
                <label for="size">Size</label>
                <input type="text" id="size" name="size" placeholder="Ex. 50 sq.m" style="width: 100%;" required>
            </div>
            <div class="form-group">
                <label for="monthlyRate">Monthly Rate</label>
                <input type="number" id="monthlyRate" name="monthlyRate" placeholder="Ex. 5000.00" style="width: 100%;" required>
            </div>
            <div class="form-group">
                <label for="availability">Availability</label>
                <!-- Use input field styled to look like a dropdown -->
                <input type="text" id="availability" name="availability" value="Available" readonly style="width: 100%; background-color: #f8f9fa; border: 1px solid #ced4da; color: #495057; padding: 0.375rem 0.75rem; font-size: 1rem; cursor: not-allowed;" required>
            </div>
            <div class="form-actions">
                <button type="submit" id="submitBtn" class="btn btn-success">Add Office Space</button>
                <button type="button" class="btn btn-secondary" id="addCancelBtn">Cancel</button>
            </div>
        </form>
    </div>
</div>


<!-- Update Space Modal -->
<div id="updateSpaceModal" class="modal">
    <div class="modal-content">
        <h2>Update Office Space</h2><br><br>
        <form id="updateSpaceForm">
            <div class="form-group">
                <label for="updateOfficeSpaceID">Office Space Number</label>
                <input type="number" id="updateOfficeSpaceID" name="updateOfficeSpaceID" readonly style="width: 100%; background-color: #f8f9fa; border: 1px solid #ced4da; color: #495057; padding: 0.375rem 0.75rem; font-size: 1rem; cursor: not-allowed;" required>
            </div>
            <div class="form-group">
                <label for="updateFloorNumber">Floor Number</label>
                <input type="text" id="updateFloorNumber" name="updateFloorNumber" required>
            </div>
            <div class="form-group">
                <label for="updateSize">Size</label>
                <input type="text" id="updateSize" name="updateSize" required>
            </div>
            <div class="form-group">
                <label for="updateMonthlyRate">Monthly Rate</label>
                <input type="number" id="updateMonthlyRate" name="updateMonthlyRate" required>
            </div>
            <div class="form-group">
                <label for="updateAvailability">Availability Status</label>
                <!-- Use input field styled to look like a dropdown for availability -->
                <input type="text" id="updateAvailability" name="updateAvailability" readonly style="width: 100%; background-color: #f8f9fa; border: 1px solid #ced4da; color: #495057; padding: 0.375rem 0.75rem; font-size: 1rem; cursor: not-allowed;" required>
            </div>
            <div class="form-actions">
                <button type="submit" id="updateSubmitBtn" class="btn btn-success">Update</button>  
                <button type="button" id="updateCancelBtn" class="btn btn-secondary">Cancel</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>

