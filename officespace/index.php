<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Montserrat', sans-serif;
        }

        body {
            background-color: #c9d6ff;
            background: linear-gradient(to right, #e2e2e2, #c9d6ff);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            height: 100vh;
        }

        .container {
            background-color: #fff;
            border-radius: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.35);
            overflow: hidden;
            width: 900px;
            max-width: 100%;
            min-height: 600px;
            position: fixed;
            top: 8%;
            left: 20.7%;
        }

        .container p {
            font-size: 14px;
            line-height: 20px;
            letter-spacing: 0.3px;
            margin: 20px 0;
        }

        .container span {
            font-size: 12px;
        }

        .container a {
            color: #333;
            font-size: 13px;
            text-decoration: none;
            margin: 15px 0 10px;
        }

        .container button {
            background-color: #1707c4;
            color: #fff;
            font-size: 12px;
            padding: 10px 45px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-top: 10px;
            cursor: pointer;
        }

        .container button.hidden {
            background-color: transparent;
            border-color: #fff;
        }

        .container button.hidden {
            background-color: transparent;
            border-color: #fff;
        }

        .container form {
            background-color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            padding: 0 40px;
            height: 100%;
        }

        .container input {
            background-color: #eee;
            border: none;
            margin: 8px 0;
            padding: 10px 15px;
            font-size: 13px;
            border-radius: 8px;
            width: 100%;
            outline: none;
        }

        .form-row {
            display: flex;
            justify-content: space-between;
            width: 100%;
        }

        .form-row .column {
            width: 32%; /* For 3 columns (Last, First, Middle Name) */
        }


        .form-row input {
            width: 48%;
        }

        .form-row .address,
        .form-row .phone-email {
            width: 100%;
        }

        .form-container {
            position: absolute;
            top: 0;
            height: 100%;
            transition: all 0.6s ease-in-out;
        }

        .sign-in {
            left: 0;
            width: 60%;
            padding-left: 40px;
            padding-right: 40px;
            z-index: 2;
        }

        .container.active .sign-in {
            transform: translateX(100%);
        }

        .sign-up {
            left: 0;
            width: 60%;
            opacity: 0;
            z-index: 1;
        }

        .container.active .sign-up {
            transform: translateX(67%);
            opacity: 1;
            z-index: 5;
            animation: move 0.6s;
        }

        @keyframes move {
            0%, 49.99% {
                opacity: 0;
                z-index: 1;
            }

            50%, 100% {
                opacity: 1;
                z-index: 5;
            }
        }

        .social-icons {
            margin: 20px 0;
        }

        .social-icons a {
            border: 1px solid #ccc;
            border-radius: 20%;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            margin: 0 3px;
            width: 40px;
            height: 40px;
        }

        .toggle-container {
            position: absolute;
            top: 0;
            left: 60%;
            width: 40%;
            height: 100%;
            overflow: hidden;
            transition: all 0.6s ease-in-out;
            border-radius: 150px 0 0 100px;
            z-index: 1000;
        }

        .container.active .toggle-container {
            transform: translateX(-150%);
            border-radius: 0 150px 100px 0;
        }

        .toggle {
            background-color: #1707c4;
            height: 100%;
            background: linear-gradient(to right, #4036aec8, #1707c4);
            color: #fff;
            position: absolute;
            width: 200%;
            transform: translateX(-50%);
            transition: all 0.6s ease-in-out;
        }

        .container.active .toggle {
            transform: translateX(0);
        }

        .toggle-panel {
            position: absolute;
            width: 35%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            padding: 0 30px;
            text-align: center;
            top: 0;
            transform: translateX(0);
            transition: all 0.6s ease-in-out;
        }

        .toggle-left {
            left: 50px;
            transform: translateX(-200%);
        }

        .container.active .toggle-left {
            transform: translateX(0);
        }

        .toggle-right {
            right: 50px;
            transform: translateX(0);
        }

        .container.active .toggle-right {
            transform: translateX(200%);
        }

        .sign-up-header {
            margin-top: 12px;
        }

        .sign-in-header {
            display: flex;               /* Enables a row layout */
            align-items: center;         /* Vertically aligns items in the row */
            justify-content: center;     /* Horizontally centers the contents */
            height: 100px;               /* Sets a fixed height */
            margin-top: 50px;            /* Adjust spacing above */
            margin-bottom: -140px;       /* Adjust spacing below */
            padding: 10px;               /* Adds internal spacing */
            text-align: center;          /* Ensures text alignment inside child elements */
        }

        .sign-in-header h4, 
        .sign-in-header h6 {
            margin: 1px 0;           
        }

        .logo-container {
            display: flex;            /* Keeps the logo properly aligned */
            align-items: center;      /* Vertically centers the logo */
            margin-right: 10px;
        }

        .logo {
            width: 30px;
            height: 30px;
        }

        .building-details {
            display: flex;            /* Stack name and location vertically */
            flex-direction: column;
            align-items: flex-start;  /* Aligns text to the left */
        }

    </style>
</head>

<body>

    <div class="container" id="container">
        <div class="form-container sign-up">
            <form id="signupForm" method="POST" action="signup.php">
                <h1>Create Account</h1>
                <span class="sign-up-header">Personal Information</span>
        
                <!-- Last Name, First Name, Middle Name - 1 row, 3 columns -->
                <div class="form-row">
                    <input class="column" type="text" name="last_name" placeholder="Last Name" required>
                    <input class="column" type="text" name="first_name" placeholder="First Name" required>
                    <input class="column" type="text" name="middle_name" placeholder="Middle Name" required>
                </div>
        
                <!-- Address - 1 row, 1 column (spans the full width) -->
                <div class="form-row">
                    <input class="address" type="text" name="address" placeholder="Address" required>
                </div>

                <span class="sign-up-header">Login Credentials</span>
        
                <!-- Email and Phone - 1 row, 2 columns (each 50% width) -->
                <div class="form-row">
                    <input class="column-50" type="email" name="email" placeholder="Email" required>
                    <input class="column-50" type="tel" name="phone" placeholder="Phone" required>
                </div>
        
                <!-- Password and Confirm Password - 1 row, 2 columns (each 50% width) -->
                <div class="form-row">
                    <input class="column-50" type="password" name="password" placeholder="Password" required>
                    <input class="column-50" type="password" name="confirm_password" placeholder="Confirm Password" required>
                </div>
        
                <button type="submit">Sign Up</button>
            </form>
        </div>


        <div class="form-container sign-in">
            <div class="sign-in-header">
                <?php
                    include('owner/includes/database.php');
                    // Query to get the building name and location
                    $buildingDetailsSql = "SELECT Building_Ownership_Name, Building_Location FROM Owner LIMIT 1";
                    $buildingDetailsResult = mysqli_query($db_connection, $buildingDetailsSql);
            
                    if ($buildingDetailsResult && mysqli_num_rows($buildingDetailsResult) > 0) {
                        $buildingDetails = mysqli_fetch_assoc($buildingDetailsResult);
                        $buildingName = htmlspecialchars($buildingDetails['Building_Ownership_Name']); // Sanitize output
                        $buildingLocation = htmlspecialchars($buildingDetails['Building_Location']); // Sanitize output
                    } else {
                        // Fallback values if the query fails or no data is found
                        $buildingName = "Default Building Name";
                        $buildingLocation = "Default Location";
                }
                ?>
                <div class="logo-container">
                    <img class="logo" src="owner/img/logo.png" alt="Logo">
                </div>
                <div class="building-details">
                    <h4><?php echo $buildingName; ?></h4>
                    <h6><?php echo $buildingLocation; ?></h6>
                </div>
            </div>
            <form action="login.php" method="POST">
                <h1>Sign In</h1>
                <span>using your Email or Phone & password</span>
                <input type="text" name="emailLogin" placeholder="Email or Phone" >
                <input type="password" name="passwordLogin" placeholder="Password" >
                <a href="#">Forget Your Password?</a>
                <button type="submit">Sign In</button>
            </form>
        </div>        
        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left">
                    <h1>Already have an account?</h1>
                    <p></p>
                    <button class="hidden" id="login">Sign In</button>
                </div>
                <div class="toggle-panel toggle-right">
                    <h1>Does not have an account?</h1>
                    <p>Sign up and use all the system's functionalities</p>
                    <button class="hidden" id="register">Sign Up</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const container = document.getElementById("container");
        const loginBtn = document.getElementById("login");
        const registerBtn = document.getElementById("register");

        loginBtn.addEventListener("click", () => {
            container.classList.remove("active");
        });

        registerBtn.addEventListener("click", () => {
            container.classList.add("active");
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.0"></script>
    <script src="signup.js"></script>
    <script src="login.js"></script>
</body>
</html>
