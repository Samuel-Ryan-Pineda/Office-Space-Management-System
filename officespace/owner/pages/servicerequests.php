<?php
// Include the database connection (assuming 'database.php' is included here)
include('../includes/database.php');

// Fetch tenant names and office space details from the Tenant, Lease, and office_space tables
$tenant_query = "SELECT t.tenant_id, CONCAT(t.FirstName, ' ', t.MiddleName, ' ', t.LastName, ' - Space #', os.office_space_id) AS TenantNameWithSpace
                 FROM Tenant t
                 LEFT JOIN Lease l ON t.tenant_id = l.Tenant_ID
                 LEFT JOIN office_space os ON l.Office_Space_ID = os.Office_Space_ID";
$tenant_result = mysqli_query($db_connection, $tenant_query);

// Fetch the type options (Maintenance, Upgrade, Complaint)
$type_options = ['Maintenance', 'Upgrade', 'Complaint'];

// Fetch the priority options (low, medium, high)
$priority_options = ['Low', 'Medium', 'High'];

// Fetch the unresolved service request data
$request_query = "SELECT r.Request_ID, r.Tenant_ID, r.Office_Space_ID, r.Request_Date, r.Priority, r.Status, 
                         t.FirstName, t.MiddleName, t.LastName
                  FROM Request r
                  LEFT JOIN Tenant t ON r.Tenant_ID = t.tenant_id
                  WHERE r.Status = 'Unresolved'";
$request_result = mysqli_query($db_connection, $request_query);

// Fetch resolved service request data with additional columns (Type, Resolution Date)
$resolved_query = "SELECT r.Request_ID, r.Tenant_ID, r.Office_Space_ID, r.Request_Date, r.Priority, r.Status, r.Type, r.Resolution_Date,
                          t.FirstName, t.MiddleName, t.LastName
                   FROM Request r
                   LEFT JOIN Tenant t ON r.Tenant_ID = t.tenant_id
                   WHERE r.Status = 'Resolved'";
$resolved_result = mysqli_query($db_connection, $resolved_query);

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        .container {
            display: flex;
            max-width: 85%;
            justify-content: space-between;
            margin: 0px auto;
        }

        .left-column {
            width: 30%;
            font-size: 13px;
        }

        .right-column {
            width: 70%;
            font-size: 13px;
            margin-left: 20px;
            margin-top: 20px;
            font-size: 12px;
        }

        .requestForms {
            width: 100%;
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            margin: 20px 0;
            padding: 30px;
            flex-direction: column;
        }

        .form-label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        .form-field {
            margin-bottom: 15px;
        }

        select, textarea, input[type="text"], input[type="date"] {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            color: #495057;
        }

        .profile-img-left-column {
            display: flex;
            justify-content: flex-end;
            margin-top: 30px;
        }

        .saveRequestBtn {
            background-color: #1807c4;
            color: white;
        }

        .saveRequestBtn:hover {
            background-color: #01254b;
        }

        .clearRequestBtn:hover {
            background-color: #cecece;
        }

        .saveRequestBtn {
            margin-left: 20px;
        }

        .saveRequestBtn, .clearRequestBtn {
            padding: 10px;
            border: none;
            border-radius: 5px;
            width: 100%;
            cursor: pointer;
        }

        .clearRequestBtn {
            background-color: #e8e8e8;
            color: black;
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
            text-align: left;
        }

        th {
            background-color: #1807c4;
            color: #fff;
            text-align: center;
        }

        .action-btn {
            cursor: pointer;
            color: #007bff;
            text-decoration: underline;
        }

        .request-table-container {
            margin-top: 30px;
        }

        .table-header {
            margin-bottom: 10px;
        }

        .card {
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-bottom: 20px;
            overflow: hidden; /* Hide overflow for the card */
        }

        .unresolved {
            height: 300px;
        }

        .resolved {
            height: 253px;
        }
        .card h3 {
            margin-bottom: 20px;
        }

        .table-container {
            overflow-y: auto; /* Allow scrolling inside the table container */
            height: 230px; /* Adjust height based on the available space */
            margin-bottom: 10px;
        }
        
        /* Base style for all action buttons */
        .action-btn {
            cursor: pointer;
            padding: 5px;
            border-radius: 5px;
            border: none;
            text-decoration: none;
            color: white;
            transition: background-color 0.3s ease;
        }

        /* Resolve button (green) */
        .action-btn.resolve {
            background-color: #28a745; /* Green */
        }

        .action-btn.resolve:hover {
            background-color: #218838; /* Darker green on hover */
        }

        /* View Details button (blue) */
        .action-btn.view-details {
            background-color: #007bff; /* Blue */
        }

        .action-btn.view-details:hover {
            background-color: #0056b3; /* Darker blue on hover */
        }

        /* Delete button (red) */
        .action-btn.delete {
            background-color: #dc3545; /* Red */
        }

        .action-btn.delete:hover {
            background-color: #c82333; /* Darker red on hover */
        }

        .table2 {
            height: 180px;
        }
    </style>
</head>
<body>
    <div class="text">Service Requests</div>
    <div class="container">
        <!-- Left column with form -->
        <div class="left-column">
            <div class="requestForms">
                <form id="requestForm" action="includes/save_request.php" method="POST">
                    <div class="form-field">
                        <label for="tenantName" class="form-label">Tenant Name</label>
                        <select id="tenantName" name="tenant_id" required>
                            <option value="">Select Tenant</option>
                            <?php while ($row = mysqli_fetch_assoc($tenant_result)) { ?>
                                <option value="<?= $row['tenant_id'] ?>"><?= $row['TenantNameWithSpace'] ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-field">
                        <label for="type" class="form-label">Request Type</label>
                        <select id="type" name="type" required>
                            <option value="">Select Type</option>
                            <?php foreach ($type_options as $option) { ?>
                                <option value="<?= $option ?>"><?= $option ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-field">
                        <label for="description" class="form-label">Description</label>
                        <textarea id="description" name="description" placeholder="Enter request details..." required></textarea>
                    </div>

                    <div class="form-field">
                        <label for="priority" class="form-label">Priority</label>
                        <select id="priority" name="priority" required>
                            <option value="">Select Priority</option>
                            <?php foreach ($priority_options as $option) { ?>
                                <option value="<?= $option ?>"><?= $option ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-field">
                        <label for="requestDate" class="form-label">Request Date</label>
                        <input type="date" id="requestDate" name="request_date" value="<?= date('Y-m-d') ?>" required>
                    </div>

                    <div class="form-field">
                        <label for="status" class="form-label">Status</label>
                        <input type="text" id="status" name="status" value="Unresolved" required readonly>
                    </div>

                    <div class="profile-img-left-column">
                        <button type="button" id="clearRequestBtn" class="clearRequestBtn">Clear</button>
                        <button type="button" id="saveRequestBtn" class="saveRequestBtn" onclick="saveRequest(event)">Save Request</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right column with service request tables -->
        <div class="right-column">
            <div class="card unresolved">
                <h3 class="table-header">Unresolved Service Requests</h3>
                <div class="table-container">
                    <table id="unresolvedTable">
                        <thead>
                            <tr>
                                <th>Tenant Name</th>
                                <th>Office Space</th>
                                <th>Request Date</th>
                                <th>Priority</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($request_row = mysqli_fetch_assoc($request_result)) { ?>
                                <tr id="row-<?php echo $request_row['Request_ID']; ?>">
                                    <td><?= $request_row['FirstName'] . ' ' . $request_row['MiddleName'] . ' ' . $request_row['LastName'] ?></td>
                                    <td><?= $request_row['Office_Space_ID'] ?></td>
                                    <td><?= $request_row['Request_Date'] ?></td>
                                    <td><?= $request_row['Priority'] ?></td>
                                    <td>
                                        <!-- Buttons with different styles -->
                                        <button class="action-btn resolve" onclick="resolveRequest(<?php echo $request_row['Request_ID']; ?>)">Resolve</button> |
                                        <button class="action-btn view-details" onclick="viewDetails(<?php echo $request_row['Request_ID']; ?>)">View Details</button> |
                                        <button class="action-btn delete" onclick="deleteRequest(<?php echo $request_row['Request_ID']; ?>)">Delete</button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Resolved Service Requests Table -->
            <div class="card resolved">
                <h3 class="table-header">Resolved Service Requests</h3>
                <div class="table-container table2">
                    <table>
                        <thead>
                            <tr>
                                <th>Tenant Name</th>
                                <th>Office Space</th>
                                <th>Resolution Date</th>
                                <th>Priority</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($resolved_row = mysqli_fetch_assoc($resolved_result)) { ?>
                                <tr id="row-<?php echo $resolved_row['Request_ID']; ?>">
                                    <td><?= $resolved_row['FirstName'] . ' ' . $resolved_row['MiddleName'] . ' ' . $resolved_row['LastName'] ?></td>
                                    <td><?= $resolved_row['Office_Space_ID'] ?></td>
                                    <td><?= $resolved_row['Resolution_Date'] ?></td>
                                    <td><?= $resolved_row['Priority'] ?></td>
                                    <td style="text-align: center;">
                                        <button class="action-btn view-details" onclick="viewDetails(<?php echo $resolved_row['Request_ID']; ?>)" style="display: inline-block; margin: 0 5px;">View Details</button> | 
                                        <button class="action-btn delete" onclick="deleteRequest(<?php echo $resolved_row['Request_ID']; ?>)" style="display: inline-block; margin: 0 5px;">Delete</button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
