<?php
    if (file_exists('includes/database.php')) { include_once('includes/database.php'); }
    if (file_exists('../includes/database.php')) { include_once('../includes/database.php'); }
?>

<!doctype html>
<html>
    <head>
        <meta charset='utf-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1'>
        <title>Office Space Management System</title>
        <link rel="stylesheet" href="style/index.css">
        <link href='https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css' rel='stylesheet'>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.0"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script src="js/ownerinformation.js" ></script>

        <script src="js/addspace.js" ></script>
        <script src="js/deletespace.js" ></script>
        <script src="js/updatespace.js" ></script>
    
        <script src="js/addtenant.js"></script>
        <script src="js/removetenant.js" ></script>
        <script src="js/updatetenant.js" ></script>

        <script src="js/updatepayment.js" defer ></script>

        <script src="js/saverequest.js"></script>
        <script src="js/viewrequestdetails.js"></script>
        <script src="js/deleterequest.js"></script>
        <script src="js/resolverequest.js"></script>

        <script src="js/downloadinvoice.js"></script>
        <script src="js/downloadreceipt.js"></script>
        <script src="js/deleteinvoice.js"></script>

        <script src="js/downloadcontract.js"></script>

        <script>
            document.addEventListener("DOMContentLoaded", () => {
                // Automatically load the Dashboard page
                loadPage('pages/ownerdashboard.php', 'content', {
                    currentTarget: document.querySelector('.menu-links .nav-link:first-child') // Simulates the Dashboard nav-link
                });
            });

            function loadPage(url, elementId, event, callback) {
                let xmlhttp = new XMLHttpRequest();

                xmlhttp.onreadystatechange = function () {
                    if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                        // Load the content into the specified element
                        document.getElementById(elementId).innerHTML = xmlhttp.responseText;

                        // Execute any scripts in the loaded content
                        let scripts = document.getElementById(elementId).getElementsByTagName('script');
                        for (let i = 0; i < scripts.length; i++) {
                            eval(scripts[i].innerHTML);
                        }

                        // Additional logic for modals
                        if (document.getElementById('addSpaceModal') && document.getElementById('updateSpaceModal')) {
                            initializeAddSpaceModal();
                            initializeUpdateSpaceModal();
                        }

                        // Global page load callback
                        if (typeof callback === 'function') {
                            callback();
                        }
                    }
                };

                xmlhttp.open("GET", url, true);
                xmlhttp.send();

                // Update active state for nav links
                const navLinks = document.querySelectorAll('.nav-link');
                navLinks.forEach(link => link.classList.remove('active'));
                if (event && event.currentTarget) {
                    event.currentTarget.classList.add('active');
                }
            }

        </script>
    </head>

    <body className='snippet-body'>
        <nav class="sidebar">
            <header>
                <div class="image-text">
                    <span class="image">
                        <img src="img/logo.png" alt="">
                    </span>

                    <div class="text logo-text">
                        <span class="name">Office Space</span>
                        <span class="profession">Management System</span>
                    </div>
                </div>

                <i class='bx bx-chevron-right toggle'></i>
            </header>

            <div class="menu-bar">
                <div class="menu">

                    <ul class="menu-links">
                        <li class="nav-link">
                            <a href="javascript:void(0);" onclick="loadPage('pages/ownerdashboard.php', 'content', event)" class="nav-link">
                                <i class='bx bx-home-alt icon' ></i>
                                <span class="text nav-text">Dashboard</span>
                            </a>
                        </li>

                        <li class="nav-link" id="ownerinformationLink">
                            <a href="javascript:void(0);" onclick="loadPage('pages/ownerinformation.php', 'content', event)" class="nav-link">
                                <i class='bx bx-user-pin icon' ></i>
                                <span class="text nav-text">Owner Information</span>
                            </a>
                        </li>

                        <li class="nav-link" id="spacemanagementLink">
                            <a href="javascript:void(0);" onclick="loadPage('pages/spacemanagement.php', 'content', event)" class="nav-link">
                                <i class='bx bx-building icon' ></i>
                                <span class="text nav-text">Space Management</span>
                            </a>
                        </li>

                        <li class="nav-link" id="tenantmanagementLink">
                            <a href="javascript:void(0);" onclick="loadPage('pages/tenantmanagement.php', 'content', event)" class="nav-link">
                                <i class='bx bx-user icon'></i>
                                <span class="text nav-text">Tenant Management</span>
                            </a>
                        </li>

                        <li class="nav-link" id="billingandinvoicingLink">
                            <a href="javascript:void(0);" onclick="loadPage('pages/billingandinvoicing.php', 'content', event)" class="nav-link">
                                <i class='bx bx-money icon' ></i>
                                <span class="text nav-text">Billing and Invoicing</span>
                            </a>
                        </li>

                        <li class="nav-link" id="servicerequestsLink">
                            <a href="javascript:void(0);" onclick="loadPage('pages/servicerequests.php', 'content', event)" class="nav-link">
                                <i class='bx bx-paint-roll icon' ></i>
                                <span class="text nav-text">Service Request</span>
                            </a>
                        </li>

                        <li class="nav-link">
                            <a href="javascript:void(0);" onclick="loadPage('pages/contracts.php', 'content', event)" class="nav-link">
                                <i class='bx bx-book-content icon' ></i>
                                <span class="text nav-text">Contracts</span>
                            </a>
                        </li>

                    </ul>
                </div>

                <div class="bottom-content">
                    <li class="">
                        <a href="#" id="logoutButton">
                            <i class='bx bx-log-out icon'></i>
                            <span class="text nav-text">Logout</span>
                        </a>
                    </li>
                </div>
            </div>
        </nav>

        <section class="home">
            <div id="content"></div>
        </section>

        <script type="text/javascript">
            const body = document.querySelector('body'),
            sidebar = body.querySelector('nav'),
            toggle = body.querySelector(".toggle"),
            modeSwitch = body.querySelector(".toggle-switch"),
            modeText = body.querySelector(".mode-text");

            toggle.addEventListener("click", () => {
                sidebar.classList.toggle("close");
            })
        </script>
        
        <script type='text/javascript'>var myLink = document.querySelector('a[href="#"]');
                                myLink.addEventListener('click', function(e) {
                                  e.preventDefault();
                                });
        </script>  

    <script>
        document.getElementById('logoutButton').addEventListener('click', function(e) {
            e.preventDefault(); // Prevent the default link action

            // SweetAlert2 confirmation dialog
            Swal.fire({
                title: 'Are you sure?',
                text: 'Do you really want to log out?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, log me out',
                cancelButtonText: 'No, stay here',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirect to the desired page if the user confirms
                    window.location.href = '../index.php'; // Change the URL as needed
                }
            });
        });
    </script>
    </body>
</html>