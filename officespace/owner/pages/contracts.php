<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        .container {
            width: 85%;
            margin: 20px auto;
            font-size: 13px;
        }

        .card {
            background-color: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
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

        /* Button Styles */
        .btn {
            padding: 8px 16px;
            font-size: 13px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-success {
            background-color: #007bff;
            color: white;
            border: none;
        }

        /* Hover Effects for Buttons */
        .btn:hover {
            background-color: #343a40;
            color: #fff;
        }

        .btn-success:hover {
            background-color: #004085;
            color: #fff;
        }
    </style>
</head>
<body>

<div class="text">Download Contract of Lease</div>

<div class="container mt-4">
    <div class="card">
        <div class="card-body">
            <table id="myTable">
                <thead>
                    <tr>
                        <th>Office Space No.</th>
                        <th>Tenant</th>
                        <th>Monthly Rate</th>
                        <th>Rent Start</th>
                        <th>Rent End</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    require '../includes/database.php';
                    $query = "
                        SELECT 
                            u.Tenant_ID, u.FirstName, u.LastName, u.MiddleName,
                            o.office_space_id, o.floor_number, 
                            o.size, o.monthly_rate, 
                            l.start_date, l.end_date
                        FROM Lease l
                        JOIN Tenant u ON l.Tenant_ID = u.Tenant_ID
                        JOIN office_space o ON l.Office_Space_ID = o.Office_Space_ID
                        ORDER BY o.office_space_id";  // Order by office_space_id

                    $result = mysqli_query($db_connection, $query);

                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            // Concatenate the Tenant's Name
                            $tenantName = htmlspecialchars($row['FirstName'] ?? '') . ' ' . htmlspecialchars($row['MiddleName'] ?? '') . ' ' . htmlspecialchars($row['LastName'] ?? '');
                            // Concatenate Office Space details
                            $officeSpace = 'Space No. <b>' . htmlspecialchars($row['office_space_id'] ?? '') . '</b>';

                            echo '<tr>';
                            // Office Space Column
                            echo '<td style="text-align: left;">' . $officeSpace . '</td>';
                            // Tenant Name Column
                            echo '<td style="text-align: left;"><b>' . $tenantName . '</b></td>';
                            // Monthly Rate Column
                            echo '<td>₱' . htmlspecialchars($row['monthly_rate'] ?? '') . '</td>';
                            // Rent Start Column
                            echo '<td>' . htmlspecialchars($row['start_date'] ?? '') . '</td>';
                            // Rent End Column
                            echo '<td>' . htmlspecialchars($row['end_date'] ?? '') . '</td>';
                            // Action Column
                            echo '<td>';
                            echo '<button class="btn btn-success btn-sm download-btn" onclick="downloadTenantContract(this)"  data-Tenant-id="' . htmlspecialchars($row['Tenant_ID'] ?? '') . '">Download</button>';
                            echo '</td>';
                            echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="6">No leased office spaces.</td></tr>';
                    }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
