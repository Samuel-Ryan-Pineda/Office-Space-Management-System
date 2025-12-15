<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get the POST data
$data = json_decode(file_get_contents('php://input'), true);

// Check if Tenant ID was received
if (!$data || !isset($data['invoiceId'])) {
    http_response_code(400);  // Bad Request
    echo 'Invalid input or missing data';
    exit;
}

// Get Tenant ID from the received data
$Billing_Id = $data['invoiceId'];

// Database connection setup
require 'database.php';

$query = "SELECT b.Billing_ID, b.Amount, b.Date_Paid, b.Payment_Status, 
                t.FirstName, t.MiddleName, t.LastName, t.Email, os.Office_Space_ID as Office_Space_Name
        FROM Billing b
        JOIN Lease l ON b.Lease_ID = l.Lease_ID
        JOIN Tenant t ON l.Tenant_ID = t.Tenant_ID  
        JOIN office_space os ON l.Office_Space_ID = os.Office_Space_ID 
        WHERE b.Billing_ID = $Billing_Id ";
    $invoiceResult = mysqli_query($db_connection, $query);
    $invoice = mysqli_fetch_assoc($invoiceResult);

    // Prepare the invoice details for PDF generation
    $tenantName = $invoice['FirstName'] . ' ' . $invoice['MiddleName'] . ' ' . $invoice['LastName'];
    $tenantEmail = $invoice['Email'] ?? 'Not provided';
    $amount = number_format($invoice['Amount'], 2);
    $datePaid = date('F d, Y', strtotime($invoice['Date_Paid']));
    $officeSpace = $invoice['Office_Space_Name'];


    // Second query: Get owner building information
    $ownerQuery = "SELECT 
        CONCAT(FirstName, ' ', MiddleName, ' ', LastName) AS OwnerName,
        Building_Ownership_Name, Building_Location
        FROM Owner";
    $ownerResult = mysqli_query($db_connection, $ownerQuery);
    $owner = mysqli_fetch_assoc($ownerResult);

    // Prepare owner building details
    $buildingName = $owner['Building_Ownership_Name'] ?? 'Not available';
    $buildingLocation = $owner['Building_Location'] ?? 'Not provided';
    $ownerName = $owner['OwnerName'] ?? 'Not provided';

    // Create the PDF instance
    require 'fpdf/fpdf.php';
    $pdf = new FPDF();
    $pdf->AddPage('P', array(6 * 25.4, 5 * 25.4)); // Add a page with 'P' (Portrait) orientation and 'Legal' size (8.5 x 14 inches)
    $pdf->SetMargins(10, 10, 10); // Set margins (left, top, right)
    $pdf->SetFont('Arial', '', 10); // Set font to Arial, normal, size 10

    // Set font to Arial, normal, size 12px
    $pdf->SetFont('Arial', 'B', 12);

    // Add Building Name
    $pdf->Cell(0, 5, $buildingName, 0, 1, 'C');

    // Add Building Location
    $pdf->Cell(0, 5, $buildingLocation, 0, 1, 'C');

    // Set font to Arial, normal, size 14px
    $pdf->SetFont('Arial', 'B', 14);

    $pdf->Ln(3); // Add a line break after the title section
    // Add Invoice Number
    $invoiceNumber = 'Receipt #' . str_pad($invoice['Billing_ID'], 4, '0', STR_PAD_LEFT);
    $pdf->Cell(0, 15, $invoiceNumber, 0, 1, 'C');
    $pdf->Ln(12); // Add a line break after the title section
    
    // Tenant details
    $pdf->SetFont('Arial', 'B', 12); // Set font to bold for labels
    $pdf->Cell(50, 5, 'Tenant Name:', 0, 0);
    $pdf->SetFont('Arial', '', 12); // Set font back to normal for the value
    $pdf->Cell(100, 5, $tenantName, 0, 1);

    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(50, 5, 'Email:', 0, 0);
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(100, 5, $tenantEmail, 0, 1);

    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(50, 5, 'Office Space:', 0, 0);
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(100, 10, $officeSpace, 0, 1);
    $pdf->Ln(3); // Line break

    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(50, 5, 'Payment Date:', 0, 0);
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(100, 5, $datePaid, 0, 1);

    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(50, 5, 'Amount:', 0, 0);
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(100, 5, 'P' . $amount, 0, 1);
    $pdf->Ln(12); // Line break

    // Footer with status and instructions
    $pdf->SetFont('Arial', 'I', 10);
    $pdf->Cell(150, 10, 'Payment Status: ' . ($invoice['Payment_Status'] ?? 'Unpaid'), 0, 1, 'L');

    // Add a line for the signature
    $pdf->Ln(5); // Add some space before the signature line
    $pdf->SetFont('Arial', '', 10);

    // Signature line aligned to the right
    $pdf->Cell(0, 5, '___________________________', 0, 1, 'R'); // Signature line
    $pdf->Cell(0, 5, 'Authorized Signatory          ', 0, 1, 'R'); // Label below the line

    // Add Owner Name aligned to the right
    $pdf->Ln(3); // Add some space before the owner name
    $pdf->SetFont('Arial', 'B', 10); // Set font to bold
    $pdf->Cell(0, 5, $ownerName . '          ', 0, 1, 'R'); // Owner name aligned to the right
    $pdf->SetFont('Arial', 'B', 10); // Set font to bold
    $pdf->Cell(0, 2, 'Owner                     ', 0, 1, 'R'); 


    // Output the PDF to the browser
    $pdf->Output('D', "Receipt_" . preg_replace('/[^A-Za-z0-9_]/', '_', $tenantName) . ".pdf");

    exit; // Stop script execution after download
?>
