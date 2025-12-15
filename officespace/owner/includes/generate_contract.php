<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get the POST data
$data = json_decode(file_get_contents('php://input'), true);

// Check if Tenant ID was received
if (!$data || !isset($data['TenantId'])) {
    http_response_code(400);  // Bad Request
    echo 'Invalid input or missing data';
    exit;
}

// Get Tenant ID from the received data
$TenantId = $data['TenantId'];

// Database connection setup
require 'database.php';

// Fetch Owner's Name (Role = 'Owner') and Address
$ownerQuery = "SELECT Nationality, 
                      CONCAT(FirstName, ' ', MiddleName, ' ', LastName) AS OwnerName, 
                      Building_Location, 
                      OwnerAddress 
               FROM Owner 
               WHERE Owner_ID = 1";
$ownerResult = mysqli_query($db_connection, $ownerQuery);
$owner = mysqli_fetch_assoc($ownerResult);

// Set Owner's Name and Address
$ownerName = $owner['OwnerName'];
$ownerAddress = 'Barangay ' . $owner['OwnerAddress'];  // Adjust based on actual address format
$ownerNationality = $owner['Nationality'];
$buildingLocation = $owner['Building_Location'];

// Fetch Tenant (Tenant) Information
$TenantQuery = "SELECT FirstName, MiddleName, LastName, Email, Phone, TenantAddress, Nationality FROM Tenant WHERE Tenant_ID = $TenantId";
$TenantResult = mysqli_query($db_connection, $TenantQuery);
$Tenant = mysqli_fetch_assoc($TenantResult);

// Fetch Office Space and Lease Details (including Office Space ID)
$leaseQuery = "SELECT ls.Office_Space_ID, ls.Floor_Number, ls.Size, ls.Monthly_Rate, l.Start_Date, l.End_Date 
               FROM Lease l 
               JOIN Office_Space ls ON l.Office_Space_ID = ls.Office_Space_ID
               WHERE l.Tenant_ID = $TenantId";  // Use Tenant_ID as the Tenant reference
$leaseResult = mysqli_query($db_connection, $leaseQuery);
$lease = mysqli_fetch_assoc($leaseResult);

// Fetch the count of office spaces
$countOfficeSpaceQuery = "SELECT COUNT(*) AS OfficeSpaceCount FROM Office_Space";
$countOfficeSpaceResult = mysqli_query($db_connection, $countOfficeSpaceQuery);
$countOfficeSpaceData = mysqli_fetch_assoc($countOfficeSpaceResult);
$countOfficeSpaceNumber = $countOfficeSpaceData['OfficeSpaceCount'];

// Convert the office space count to words (One, Two, etc.)
$countOfficeSpaceWords = convertNumberToWords($countOfficeSpaceNumber);

// Combine both numeric and word format into one variable
$countOfficeSpace = $countOfficeSpaceWords . ' (' . $countOfficeSpaceNumber . ')';

// Check if all required data was fetched
if (!$owner || !$Tenant || !$lease) {
    http_response_code(400);  // Bad Request
    echo 'Missing information for generating contract';
    exit;
}

// Extract Tenant (tenant) and office space details
$TenantName = $Tenant['FirstName'] . ' ' . $Tenant['MiddleName'] . ' ' . $Tenant['LastName'];
$TenantAddress = 'Barangay ' . $Tenant['TenantAddress'];
$TenantNationality = $Tenant['Nationality'];
$monthlyRate = $lease['Monthly_Rate'];
$monthlyRateWords = convertNumberToWords($monthlyRate);
$monthlyRateFormatted = strtoupper($monthlyRateWords) . ' PESOS (PHP ' . number_format($monthlyRate, 2) . ')';

$securityDepositValue = $monthlyRate * 2;
$securityDepositWords = convertNumberToWords($securityDepositValue);
$securityDeposit = strtoupper($securityDepositWords) . ' PESOS (PHP ' . number_format($securityDepositValue, 2) . ')';

$startDateObj = new DateTime($lease['Start_Date']);
$startDate = $startDateObj->format('F j, Y');
$startDay = $startDateObj->format('j');
$ordinalStartDay = getOrdinalSuffix($startDay);

$endDate = date("F j, Y", strtotime($lease['End_Date']));
$endDateObj = new DateTime($lease['End_Date']);
$interval = $startDateObj->diff($endDateObj);
$termLength = $interval->y * 12 + $interval->m;
$termLengthWords = convertNumberToWords($termLength);
$termLengthFormatted = $termLengthWords . ' (' . $termLength . ') months';

// Generate PDF
require 'fpdf/fpdf.php';
$pdf = new FPDF();
$pdf->AddPage('P', 'Legal');
$pdf->SetMargins(10, 10, 10);
$pdf->SetFont('Arial', '', 10);

// Title
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 9, 'CONTRACT OF LEASE', 0, 1, 'C');
$pdf->Ln(1);

// Contract content
$pdf->SetFont('Arial', 'B', 10);
$pdf->Write(5, "KNOWN ALL MEN BY THESE PRESENTS:\n\n");

$pdf->SetFont('Arial', '', 10);
$pdf->Write(5, "          This ");
$pdf->SetFont('Arial', 'B', 10);
$pdf->Write(5, "CONTRACT OF LEASE ");
$pdf->SetFont('Arial', '', 10);
$pdf->Write(5, "is made and executed by and between:\n\n");

$pdf->SetFont('Arial', 'B', 10); 
$pdf->Write(5, "          " . strtoupper($ownerName));
$pdf->SetFont('Arial', '', 10); 
$pdf->Write(5, ", of legal age, $TenantNationality citizen, and a resident of ");
$pdf->SetFont('Arial', 'B', 10);  
$pdf->Write(5, "$ownerAddress");
$pdf->SetFont('Arial', '', 10);  
$pdf->Write(5, ", hereinafter referred to as the ");
$pdf->SetFont('Arial', 'B', 10);  
$pdf->Write(5, "LESSOR;\n");

$pdf->SetFont('Arial', 'B', 10);  
$pdf->Cell(0, 5, "-AND-", 0, 5, 'C');  // The 'C' argument centers the text
$pdf->Ln(0);  // Optional: adds a line break after the centered text

$pdf->SetFont('Arial', 'B', 10); 
$pdf->Write(5, "          " . strtoupper($TenantName));
$pdf->SetFont('Arial', '', 10); 
$pdf->Write(5, ", of legal age, $ownerNationality citizen, and a resident of ");
$pdf->SetFont('Arial', 'B', 10); 
$pdf->Write(5, "$TenantAddress");
$pdf->SetFont('Arial', '', 10);  
$pdf->Write(5, ", hereinafter referred to as the ");
$pdf->SetFont('Arial', 'B', 10);  
$pdf->Write(5, "LESSEE.\n\n");

$pdf->SetFont('Arial', 'B', 10);  
$pdf->Cell(0, 5, "WITNESSETH:", 0, 5, 'C');  // The 'C' argument centers the text
$pdf->Ln(0); 
$pdf->SetFont('Arial', 'B', 10); 
$pdf->Write(5, "          WHEREAS");
$pdf->SetFont('Arial', '', 10); 
$pdf->Write(5, ", the LESSOR is the lawful owner of a commercial building consisting of ");
$pdf->SetFont('Arial', 'B', 10);  
$pdf->Write(5, "$countOfficeSpace office rental units ");
$pdf->SetFont('Arial', '', 10);  
$pdf->Write(5, "situated at $buildingLocation;\n");

$pdf->SetFont('Arial', 'B', 10);  
$pdf->Write(5, "          WHEREAS");
$pdf->SetFont('Arial', '', 10);  
$pdf->Write(5, ", the LESSOR has agreed to lease ");
$pdf->SetFont('Arial', 'B', 10); 
$pdf->Write(5, "one (1) office rental unit ");
$pdf->SetFont('Arial', '', 10); 
$pdf->Write(5, "to the LESSEE under the terms and conditions mutually agreed upon as follows:\n");

$pdf->SetFont('Arial', 'B', 10);  
$pdf->Write(5, "          NOW THEREFORE");
$pdf->SetFont('Arial', '', 10);  
$pdf->Write(5, ", for and in consideration of all the foregoing premises and of the terms and conditions, both
parties have agreed on the following;\n\n");

$pdf->SetFont('Arial', 'B', 10); 
$pdf->Write(9, "TERMS AND CONDITIONS\n");

$pdf->SetFont('Arial', 'B', 10); 
$pdf->Write(5, "1. TERM");
$pdf->SetFont('Arial', '', 10); 
$pdf->Write(5, ". The term of the lease shall be for ");
$pdf->SetFont('Arial', 'B', 10); 
$pdf->Write(5, "$termLengthFormatted");
$pdf->SetFont('Arial', '', 10); 
$pdf->Write(5, ", commencing on ");
$pdf->SetFont('Arial', 'B', 10);  
$pdf->Write(5, "$startDate");
$pdf->SetFont('Arial', '', 10);  
$pdf->Write(5, ", and ending on ");
$pdf->SetFont('Arial', 'B', 10);  
$pdf->Write(5, "$endDate");
$pdf->SetFont('Arial', '', 10);  
$pdf->Write(5, ". This contract may be renewed for another term upon mutual agreement, provided that the LESSEE notifies the LESSOR of her intention to renew at least two (2) months before the expiration of this lease.\n\n");

$pdf->SetFont('Arial', 'B', 10);  
$pdf->Write(5, "2. LEASE RENTAL");
$pdf->SetFont('Arial', '', 10);  
$pdf->Write(5, ". The monthly rental for one (1) office unit is set at ");
$pdf->SetFont('Arial', 'B', 10);  // Bold font for monthly rate
$pdf->Write(5, "$monthlyRateFormatted");
$pdf->SetFont('Arial', '', 10);  // Regular font for the rest
$pdf->Write(5, ", payable in full every ");
$pdf->SetFont('Arial', 'B', 10);  // Bold font for the ordinal day
$pdf->Write(5, "$ordinalStartDay");
$pdf->SetFont('Arial', '', 10);  // Regular font for the rest
$pdf->Write(5, " of the month without the need for demand. The LESSEE shall pay a security deposit equivalent to two (2) months' rent, amounting to ");
$pdf->SetFont('Arial', 'B', 10);  // Bold font for security deposit
$pdf->Write(5, "$securityDeposit");
$pdf->SetFont('Arial', '', 10);  // Regular font for the rest
$pdf->Write(5, ", upon execution of this contract. The security deposit may be used against unpaid obligations at the end of this lease term.\n\n");

$pdf->SetFont('Arial', 'B', 10); 
$pdf->Write(5, "3. UTILITIES");
$pdf->SetFont('Arial', '', 10); 
$pdf->Write(5, ". The LESSEE shall be solely responsible for the payment of all utilities, including but not limited to water, electricity, telephone, internet, and other services utilized within the leased premises.\n\n");

$pdf->SetFont('Arial', 'B', 10);
$pdf->Write(5, "4. IMPROVEMENTS. ");
$pdf->SetFont('Arial', '', 10); 
$pdf->Write(5, "The LESSEE shall not make or cause any major improvements or structural changes to the premises without the prior written consent of the LESSOR. ");
$pdf->Write(5, "Ordinary repairs arising from daily use of the premises shall be undertaken by the LESSEE at her own expense, without reimbursement rights. ");
$pdf->Write(5, "Any improvements introduced by the LESSEE shall become the property of the LESSOR upon termination of this lease and may not be removed unless otherwise agreed in writing.\n\n");

$pdf->SetFont('Arial', 'B', 10);
$pdf->Write(5, "5. USE OF PREMISES");
$pdf->SetFont('Arial', '', 10);
$pdf->Write(5, ". The leased premises shall be used exclusively for office-related purposes. The LESSEE shall not use the premises for illegal activities or purposes contrary to law. The LESSEE shall not sublease, assign, or transfer rights under this contract to any third party without the prior written consent of the LESSOR.\n");
$pdf->Write(5, "All business-related taxes and assessments connected with the LESSEE's operations within the leased premises shall be for the sole account of the LESSEE.\n\n");

$pdf->SetFont('Arial', 'B', 10);
$pdf->Write(5, "6. ACKNOWLEDGEMENT OF PREMISES CONDITION");
$pdf->SetFont('Arial', '', 10);
$pdf->Write(5, ". The LESSEE acknowledges that the premises are in tenantable condition at the commencement of the lease and undertakes to maintain them in good condition throughout the lease term. Compliance with municipal or national laws, ordinances, and sanitation regulations related to the premises shall be the LESSEE's responsibility.\n\n");

$pdf->SetFont('Arial', 'B', 10);
$pdf->Write(5, "7. TERMINATION.\n");
$pdf->SetFont('Arial', '', 10);
$pdf->Write(5, "This contract shall terminate under the following conditions:\n");
$pdf->Write(5, "    A. Upon the expiration of the lease term stated in Section 1;\n");
$pdf->Write(5, "    B. Non-payment of monthly rental fees;\n");
$pdf->Write(5, "    C. Violation of any terms or conditions of this contract;\n");
$pdf->Write(5, "    D. Sale of the leased premises by the LESSOR to another party.\n");
$pdf->Write(5, "In the event of non-payment or breach, the contract shall be deemed rescinded, and the LESSOR may demand the LESSEE vacate the premises immediately.\n\n");

$pdf->SetFont('Arial', 'B', 10);
$pdf->Write(5, "8. PAYMENT OF DAMAGES");
$pdf->SetFont('Arial', '', 10);
$pdf->Write(5, ". Violations of the terms herein shall render the offending party liable for damages, in addition to costs of suit and attorney's fees.\n\n");

$pdf->SetFont('Arial', 'B', 10);
$pdf->Write(5, "9. ACTS OF GOD");
$pdf->SetFont('Arial', '', 10);
$pdf->Write(5, ". The LESSOR shall not be held liable for damages or disruptions caused by natural calamities such as fire, flood, typhoon, earthquake, or other similar events beyond her control.\n");



// Set font for the page
$pdf->SetFont('Arial', '', 10);

// Add the "IN WITNESS WHEREOF" section
$pdf->Write(5, "IN WITNESS WHEREOF, the parties hereunto affix their signatures on this _________ of ______________, here at ___________________________.\n\n\n\n");

// Set bold font for names
$pdf->SetFont('Arial', 'B', 10);

// Create two columns for the names
$pdf->Cell(95, 5, $ownerName, 0, 0, 'C'); // First column (owner name)
$pdf->Cell(95, 5, $TenantName, 0, 1, 'C');  // Second column (Tenant name)

// Reset to regular font for the signature lines
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(95, 5, "(Signature over Printed Name)", 0, 0, 'C'); // First column (signature label)
$pdf->Cell(95, 5, "(Signature over Printed Name)", 0, 1, 'C'); // Second column (signature label)

// Create the LESSOR and LESSEE text in two columns
$pdf->Cell(95, 5, "LESSOR", 0, 0, 'C'); // First column (LESSOR)
$pdf->Cell(95, 5, "LESSEE", 0, 1, 'C'); // Second column (LESSEE)
$pdf->Ln(5); 

// Add "Signed in the presence of:" centered
$pdf->SetFont('Arial', 'B', 10); // Bold for emphasis
$pdf->Cell(0, 5, "Signed in the presence of:", 0, 1, 'C'); // Centered text

$pdf->Ln(10); 

// Create two centered lines for signatures inside the columns
$pdf->SetFont('Arial', '', 10); // Regular font for the lines

// First column (left) line, centered
$pdf->Cell(95, 5, "____________________________", 0, 0, 'C'); // First column (owner's signature line)
$pdf->Cell(95, 5, "____________________________", 0, 1, 'C'); // Second column (Tenant's signature line)

// Add a line break (small space) between the lines and the next section
$pdf->Ln(25); 

// Set bold for ACKNOWLEDGEMENT
$pdf->SetFont('Arial', 'B', 10);
// Center the "ACKNOWLEDGEMENT" text
$pdf->Cell(0, 10, "ACKNOWLEDGEMENT", 0, 1, 'C');
$pdf->Ln(5); // Add a small line break after the centered text

// Set regular font for the text
$pdf->SetFont('Arial', '', 10);
$pdf->Write(5, "Republic of the Philippines )\n");
$pdf->Write(5, "Province of Nueva Ecija ) S.S.\n");
$pdf->Write(5, "x.............................................x\n\n");
$pdf->Write(5, "          BEFORE ME, a notary public for and in _____________________, this ________ day of ____________, personally appeared:\n\n");
$pdf->Ln(5);
// Add Identification section with three columns
$pdf->SetFont('Arial', '', 10);

// First row (Heading)
$pdf->Cell(60, 5, " ", 0, 0, 'L'); // Name aligned to the left
$pdf->Cell(60, 5, "Identification Card", 0, 0, 'C'); // Name aligned to the left
$pdf->Cell(60, 5, "Issued on/at", 0, 0, 'C'); // Centered text
$pdf->Ln(10); // Move to the next line

// Second row (Owner)
$pdf->Cell(60, 5, $ownerName, 0, 0, 'L'); // Name aligned to the left
$pdf->Cell(60, 5, "_________________________", 0, 0, 'C'); // Line centered
$pdf->Cell(60, 5, "______________________", 0, 1, 'C'); // "Issued on/at" centered
$pdf->Ln(10); // Move to the next line

// Third row (Tenant)
$pdf->Cell(60, 5, $TenantName, 0, 0, 'L'); // Name aligned to the left
$pdf->Cell(60, 5, "_________________________", 0, 0, 'C'); // Line centered
$pdf->Cell(60, 5, "______________________", 0, 1, 'C'); // "Issued on/at" centered

$pdf->Ln(10); // Add some extra space after the section


// Continue with the notary details
$pdf->Write(5, "known to me and to be the same persons who executed the foregoing instrument and acknowledged to me that the same is their free and voluntary act and deed.\n\n");
$pdf->Write(5, "WITNESSED MY HAND AND NOTARIAL SEAL on the __________ day of __________ at __________________.\n");

// Output the PDF to the browser
$pdf->Output('D', "Contract_" . preg_replace('/[^A-Za-z0-9_]/', '_', $TenantName) . ".pdf");
exit;


// Function to convert number to words
function convertNumberToWords($num) {
    $words = array(
        0 => 'zero', 1 => 'one', 2 => 'two', 3 => 'three', 4 => 'four', 5 => 'five', 
        6 => 'six', 7 => 'seven', 8 => 'eight', 9 => 'nine', 10 => 'ten', 
        11 => 'eleven', 12 => 'twelve', 13 => 'thirteen', 14 => 'fourteen', 
        15 => 'fifteen', 16 => 'sixteen', 17 => 'seventeen', 18 => 'eighteen', 
        19 => 'nineteen', 20 => 'twenty', 30 => 'thirty', 40 => 'forty', 
        50 => 'fifty', 60 => 'sixty', 70 => 'seventy', 80 => 'eighty', 90 => 'ninety'
    );

    if ($num < 20) {
        return strtolower($words[$num]);
    }

    if ($num < 100) {
        $tens = floor($num / 10) * 10;
        $ones = $num % 10;
        return strtolower($words[$tens]) . ($ones ? ' ' . strtolower($words[$ones]) : '');
    }

    if ($num < 1000) {
        $hundreds = floor($num / 100);
        $remainder = $num % 100;
        return strtolower($words[$hundreds]) . ' hundred' . ($remainder ? ' ' . convertNumberToWords($remainder) : '');
    }

    if ($num >= 1000) {
        $thousands = floor($num / 1000);
        $remainder = $num % 1000;
        return convertNumberToWords($thousands) . ' thousand' . ($remainder ? ' ' . convertNumberToWords($remainder) : '');
    }
}

// Function to get ordinal suffix
function getOrdinalSuffix($day) {
    if ($day % 100 >= 11 && $day % 100 <= 13) {
        return $day . 'th';
    }
    switch ($day % 10) {
        case 1: return $day . 'st';
        case 2: return $day . 'nd';
        case 3: return $day . 'rd';
        default: return $day . 'th';
    }
}
?>
