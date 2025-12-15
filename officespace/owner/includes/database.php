<?php

$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'officespace';
global $db_connection;
$db_connection = mysqli_connect($host, $user, $password) or die('Failed to connect to Database Server');
$db = mysqli_select_db($db_connection, $dbname);

function GetValue($sql_query) {
    global $db_connection;
    $result = mysqli_query($db_connection, $sql_query);
    $row = mysqli_fetch_array($result);
    return $row[0];
}

function isDBTableExist($dbname, $table) {
    return GetValue("SELECT COUNT(*)
            FROM information_schema.tables
            WHERE table_schema = '".$dbname."'
                AND table_name = '".$table."'
            LIMIT 1;") + 0;
}

if (!isDBTableExist($dbname, 'Tenant')) {
    // Creating Tenant Table
    mysqli_query($db_connection, 'CREATE TABLE Tenant (
                                    tenant_id INT AUTO_INCREMENT PRIMARY KEY,
                                    Role VARCHAR(50) NOT NULL, 
                                    LastName VARCHAR(50) NOT NULL,
                                    FirstName VARCHAR(50) NOT NULL,
                                    MiddleName VARCHAR(50),
                                    TenantAddress VARCHAR(255) NOT NULL,
                                    Email VARCHAR(100) NOT NULL UNIQUE,
                                    Phone VARCHAR(20) NOT NULL UNIQUE,
                                    Profile_Image VARCHAR(255) DEFAULT NULL
                                )');
                    
    // Creating Owner Table
    mysqli_query($db_connection, 'CREATE TABLE Owner (
                                    Owner_ID INT AUTO_INCREMENT PRIMARY KEY,
                                    LastName VARCHAR(50) NOT NULL,
                                    FirstName VARCHAR(50) NOT NULL,
                                    MiddleName VARCHAR(50),
                                    OwnerAddress VARCHAR(255) NOT NULL,
                                    Email VARCHAR(100) NOT NULL UNIQUE,
                                    Phone VARCHAR(20) NOT NULL UNIQUE,
                                    Nationality VARCHAR(255) NOT NULL,
                                    Building_Ownership_Name VARCHAR(100) NOT NULL,
                                    Building_Location VARCHAR(255) NOT NULL
                                )');    

    mysqli_query($db_connection, 'CREATE TABLE Admin (
                                    Admin_ID INT AUTO_INCREMENT PRIMARY KEY,
                                    Role VARCHAR(50) NOT NULL, 
                                    LastName VARCHAR(50) NOT NULL,
                                    FirstName VARCHAR(50) NOT NULL,
                                    MiddleName VARCHAR(50),
                                    AdminAddress VARCHAR(255) NOT NULL,
                                    Email VARCHAR(100) NOT NULL UNIQUE,
                                    Phone VARCHAR(20) NOT NULL UNIQUE,
                                    Password VARCHAR(255) NOT NULL,
                                    Profile_Image VARCHAR(255) DEFAULT NULL
                                )');

    // Creating Office_Space Table
    mysqli_query($db_connection, 'CREATE TABLE office_space (
                                    Office_Space_ID INT(11) NOT NULL AUTO_INCREMENT,
                                    Floor_Number VARCHAR(100) NOT NULL,
                                    Size VARCHAR(50) NOT NULL,
                                    Monthly_Rate DECIMAL(10, 2) NOT NULL,
                                    Availability_Status VARCHAR(20) NOT NULL,
                                    PRIMARY KEY (Office_Space_ID)
                                )');

    // Creating Lease Table
    mysqli_query($db_connection, 'CREATE TABLE Lease (
                                    Lease_ID INT AUTO_INCREMENT PRIMARY KEY,
                                    Tenant_ID INT NOT NULL,  
                                    Office_Space_ID INT NOT NULL,  
                                    Start_Date DATE NOT NULL,
                                    End_Date DATE NOT NULL,
                                    FOREIGN KEY (Tenant_ID) REFERENCES Tenant(Tenant_ID),
                                    FOREIGN KEY (Office_Space_ID) REFERENCES Office_Space(Office_Space_ID)
                                )');     

    // Creating Billing Table
    mysqli_query($db_connection, 'CREATE TABLE Billing (
                                    Billing_ID INT AUTO_INCREMENT PRIMARY KEY,
                                    Lease_ID INT NOT NULL,  
                                    Billing_Date DATE NOT NULL,
                                    Amount DECIMAL(10, 2) NOT NULL,
                                    Payment_Status VARCHAR(20) NOT NULL,  
                                    Due_Date DATE NOT NULL,
                                    Date_Paid DATE NULL,  
                                    FOREIGN KEY (Lease_ID) REFERENCES Lease(Lease_ID)
                                )');

    mysqli_query($db_connection, 'CREATE TABLE Request (
                                    Request_ID INT AUTO_INCREMENT PRIMARY KEY,
                                    Tenant_ID INT NOT NULL,  
                                    Office_Space_ID INT NOT NULL, 
                                    Request_Date DATE NOT NULL,
                                    Description TEXT NOT NULL,
                                    Status VARCHAR(20) NOT NULL,  
                                    Resolution_Date DATE,
                                    Type VARCHAR(50) NOT NULL,
                                    Priority VARCHAR(10) NOT NULL,
                                    FOREIGN KEY (Tenant_ID) REFERENCES Tenant(Tenant_ID),
                                    FOREIGN KEY (Office_Space_ID) REFERENCES Office_Space(Office_Space_ID)
                                    )');
}
?>
