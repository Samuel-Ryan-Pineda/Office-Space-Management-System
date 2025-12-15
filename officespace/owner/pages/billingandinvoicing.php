<?php 
include '../includes/database.php'; // Assuming this includes your database connection and functions.

$currentDate = date('Y-m-d'); // Current date (e.g., 2024-11-19)
$currentMonth = date('m'); // Current month (e.g., 11 for November)
$currentYear = date('Y'); // Current year (e.g., 2024)

// Query to fetch tenants whose lease is active for the current date
$sql = "
    SELECT u.Tenant_ID, u.FirstName, u.LastName, u.Email, l.Lease_ID, l.Start_Date, l.End_Date, os.Monthly_Rate
    FROM Tenant u
    JOIN Lease l ON u.Tenant_ID = l.Tenant_ID
    JOIN Office_Space os ON l.Office_Space_ID = os.Office_Space_ID
    WHERE l.Start_Date <= '$currentDate' AND l.End_Date >= '$currentDate'
";

$result = mysqli_query($db_connection, $sql);

// Check for results
$tenants = [];
while ($row = mysqli_fetch_assoc($result)) {
    $tenants[] = $row;
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> <!-- Ensure SweetAlert is loaded -->
    <script src="js/updatepayment.js"></script>  <!-- Ensure your JS is loaded -->
    <style>
        /* Container Styling */
        .container {
            width: 85%;
            margin: 20px auto;
            font-size: 13px;
        }

        .card {
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            padding: 30px;
            border-radius: 15px;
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

        /* Payment Status Colors */
        .unpaid {
            background-color: #ffc1c1; /* Red */
        }

        .overdue {
            background-color: #ca0404; /* Light red background for overdue invoices */
            color: white; /* Red text for overdue status */
        }

        /* Button Styles */
        .btn {
            padding: 8px;
            font-size: 13px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            width: 125px;
        }

        .btn-primary {
            background-color: #007bff;
            color: white;
            border: none;
        }

        .btn-success {
            background-color: #28a745;
            color: white;
            border: none;
            width: 120px;
        }

        .btn-danger {
            background-color: #dc3545;
            color: white;
            border: none;
            width: 125px;
        }

        /* Hover Effects for Buttons */
        .btn:hover {
            background-color: #343a40;
            color: #fff;
        }

        .btn-success:hover {
            background-color: #155725;
            color: #fff;
        }

        .btn-danger:hover {
            background-color: #c82333;
            color: #fff;
        }

        .btn-primary:hover {
            background-color: #004085;
            color: #fff;
        }
    </style>
</head>
<body>

<div class="text">Invoices for <?php echo date('F Y'); ?></div>

<div class="container">
    <div class="card">
        <!-- Billing Table -->
        <table id="billing-table">
            <thead>
                <tr>
                    <th>Invoice Number</th>
                    <th>Tenant Name</th>
                    <th>Email</th>
                    <th>Amount</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($tenants as $tenant) {
                    // Fetch all invoices for the current tenant
                    $billingSql = "
                        SELECT Billing_ID, Billing_Date, Amount, Due_Date, Payment_Status
                        FROM Billing 
                        WHERE Lease_ID = '{$tenant['Lease_ID']}' 
                        AND ( 
                            Payment_Status = 'Unpaid' -- Past unpaid invoices
                            OR (MONTH(Billing_Date) = MONTH('$currentDate') AND YEAR(Billing_Date) = YEAR('$currentDate')) -- Current month's invoices
                        )
                    ";
                    $billingResult = mysqli_query($db_connection, $billingSql);

                    while ($billing = mysqli_fetch_assoc($billingResult)) {
                        $invoiceId = $billing['Billing_ID'];
                        $amount = $billing['Amount'];
                        $dueDate = $billing['Due_Date'];
                        $paymentStatus = $billing['Payment_Status'];
                        $billingDate = date('F Y', strtotime($billing['Billing_Date']));

                        $tenantName = $tenant['FirstName'] . ' ' . $tenant['LastName'];
                        $email = $tenant['Email'];

                        // Check if the invoice is overdue
                        $currentDateFormatted = date('Y-m-d'); // Format current date for comparison
                        if ($paymentStatus === 'Unpaid' && $dueDate < $currentDateFormatted) {
                            $paymentStatus = 'Overdue'; // Set status to 'Overdue' if the payment is overdue
                        }

                        // Set row class based on payment status
                        $rowClass = $paymentStatus === 'Paid' ? 'paid' : ($paymentStatus === 'Overdue' ? 'overdue' : 'unpaid');

                        // Display the invoice in the table
                        $paymentButton = $paymentStatus === 'Paid' 
                            ? "<button class='btn btn-danger mark-as-unpaid' data-id='$invoiceId' data-action='mark_unpaid'>Mark as Unpaid</button>"
                            : "<button class='btn btn-success mark-as-paid' data-id='$invoiceId' data-action='mark_paid'>Mark as Paid</button>";

                        $downloadButton = $paymentStatus === 'Paid' 
                            ? "<button id='downloadReceiptButton' data-invoice-id='$invoiceId' class='btn btn-primary' onclick='downloadReceipt(this)'>Download Receipt</button>"
                            : "<button id='downloadInvoiceButton' data-invoice-id='$invoiceId' class='btn btn-primary' onclick='downloadInvoice(this)'>Download Invoice</button>";

                        echo "<tr class='$rowClass' data-invoice-id='$invoiceId'>
                                <td>#INV" . str_pad($invoiceId, 4, '0', STR_PAD_LEFT) . "</td>
                                <td>$tenantName</td>
                                <td>$email</td>
                                <td>₱$amount</td>
                                <td>$dueDate</td>
                                <td class='status'>$paymentStatus</td>
                                <td>
                                    $paymentButton
                                    $downloadButton
                                </td>
                            </tr>";
                    }

                    // Check if the current month's invoice needs to be generated, excluding tenants starting in the current month
                    $startMonth = date('m', strtotime($tenant['Start_Date'])); // Get the start month from the lease
                    if ($startMonth != $currentMonth) {
                        $checkInvoiceSql = "
                            SELECT Billing_ID 
                            FROM Billing 
                            WHERE Lease_ID = '{$tenant['Lease_ID']}' 
                            AND MONTH(Billing_Date) = MONTH('$currentDate') 
                            AND YEAR(Billing_Date) = YEAR('$currentDate')
                        ";
                        $invoiceResult = mysqli_query($db_connection, $checkInvoiceSql);
                        $invoiceExists = mysqli_fetch_assoc($invoiceResult);

                        if (!$invoiceExists) {
                            // Generate a new invoice for the current month
                            $startDay = date('d', strtotime($tenant['Start_Date'])); // Extract the start day
                            $currentMonthDueDate = date('Y-m-' . $startDay); // Generate due date for the current month
                            $insertInvoiceSql = "
                                INSERT INTO Billing (Lease_ID, Billing_Date, Amount, Payment_Status, Due_Date)
                                VALUES ('{$tenant['Lease_ID']}', '$currentDate', '{$tenant['Monthly_Rate']}', 'Unpaid', '$currentMonthDueDate')
                            ";
                            mysqli_query($db_connection, $insertInvoiceSql);
                        }
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<div class="text">Payment History</div>
<div class="container">
    <div class="card">
        <table id="payment-history-table">
            <thead>
                <tr>
                    <th>Invoice Number</th>
                    <th>Tenant Name</th>
                    <th>Email</th>
                    <th>Amount</th>
                    <th>Payment Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Enable error reporting for debugging
                error_reporting(E_ALL);
                ini_set('display_errors', 1);

                // Query to fetch all paid invoices and tenant details in descending order
                $paymentHistorySql = "
                    SELECT 
                        b.Billing_ID, 
                        b.Amount, 
                        b.Date_Paid, 
                        u.FirstName, 
                        u.LastName, 
                        u.Email
                    FROM Billing b
                    JOIN Lease l ON b.Lease_ID = l.Lease_ID
                    JOIN Tenant u ON l.Tenant_ID = u.Tenant_ID
                    WHERE b.Payment_Status = 'Paid'
                    ORDER BY b.Billing_ID DESC
                ";

                // Execute the query
                $paymentHistoryResult = mysqli_query($db_connection, $paymentHistorySql);

                if ($paymentHistoryResult) {
                    // Fetch and display data
                    while ($payment = mysqli_fetch_assoc($paymentHistoryResult)) {
                        $invoiceId = $payment['Billing_ID'];
                        $amount = number_format($payment['Amount'], 2); // Format amount with 2 decimal places
                        $tenantName = htmlspecialchars($payment['FirstName'] . ' ' . $payment['LastName']); // Sanitize output
                        $email = htmlspecialchars($payment['Email']); // Sanitize output
                        $datePaid = date('F d, Y', strtotime($payment['Date_Paid'])); // Format date

                        echo "<tr>
                                <td>#INV" . str_pad($invoiceId, 4, '0', STR_PAD_LEFT) . "</td>
                                <td>$tenantName</td>
                                <td>$email</td>
                                <td>₱$amount</td>
                                <td>$datePaid</td>
                                <td>
                                    <a data-invoice-id='$invoiceId' class='btn btn-primary' onclick='downloadReceipt(this)'>Download Receipt</a>
                                    <button class='btn btn-danger' onclick='deletePayment($invoiceId)'>Delete</button>
                                </td>
                              </tr>";
                    }
                } else {
                    // Display SQL error if query fails
                    echo "<tr><td colspan='6'>Error: " . mysqli_error($db_connection) . "</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>



</body>
</html>

