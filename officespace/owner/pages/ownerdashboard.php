
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        /* Styles for the dashboard */
        .container {
            width: 85%;
            margin: 0px auto;
            display: flex;
            justify-content: space-between;
        }

        .container2 {
            margin-top: 20px;
        }

        .chart-container {
            width: 35%; /* Adjusted for 2 charts side by side */
            max-width: 500px;
            padding: 10px 50px;
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            display: flex;
            justify-content: center; /* Horizontally center */
            align-items: center; /* Vertically center */
            flex-direction: column; /* Stack chart and text vertically */
            position: relative;
        }

        .line-chart-container {
            width: 35%; /* Adjusted for 2 charts side by side */
            max-width: 500px;
            padding: 20px;
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }

        canvas {
            width: 100% !important;
            height: auto !important;
        }

        .card-column {
            width: 25%; /* Adjusted for 2 columns */
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 20px; /* Added gap for spacing between cards */
            margin: 0 20px;
        }

        .card {
            width: 100%;
            height: 100%;
            padding: 10px 20px;
            border-radius: 15px;
            background-color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }

        .card h3, .revenue-header {
            margin-top: 20px;
            margin-bottom: 10px;
            text-align: center;
            color: #6C6C6C;
            font-size: 12px;
        }

        .card h3 {
            font-size: 12px;
        }

        .card-content {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-animation {
            flex: 0 0 auto;
            max-width: 40%;
            margin-right: 10px;
        }

        .card-animation img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            margin-left: 25px;
        }

        .card-count {
            flex: 1;
            text-align: center;
        }

        .card h1 {
            font-size: 35px;
            color: #1707C4;
            margin-right: 25px;
        }

        #totalRevenue, #totalRevenueThisYear, #availableText{
            color: #1707C4;
            font-size: 20px;
        }

        #occupiedText {
            color: #B90000;
            font-size: 20px;
        }

        /* New style for available and occupied text below chart */
        .availability-info {
            display: flex;
            justify-content: space-between; /* Distribute the columns evenly */
            margin-top: 10px;
            text-align: center;
            font-size: 12px;
            color: #6C6C6C;
        }

        .availability-column {
            flex: 1; /* Make columns take equal space */
            padding: 0 10px; /* Optional padding for spacing */
        }

        .availability-info span {
            display: block;
            font-weight: bold;
        }

        .availability-header {
            font-size: 12px;
        }

        .unresolved-requests-section, .service-request-priority, .unpaid-overdue-section, .upcoming-expiration-section {
            width: 49%;
            margin-top: 0px;
            padding: 20px;
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            max-height: 210px;
        }

        .unresolved-requests-section h3, .service-request-priority h3, .unpaid-overdue-section h3, .upcoming-expiration-section h3 {
            margin-bottom: 10px;
            text-align: center;
            font-size: 13px;
            color: #6C6C6C;
        }

        .payment-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .payment-table th, .payment-table td {
            padding: 6px;
            border: 1px solid #ddd;
        }

        .payment-table th {
            background-color: #f4f4f4;
            color: #333;
            font-weight: bold;
            font-size: 13px;
        }

        tbody {
            font-size: 11px;
        }

        .payment-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .table-container {
            max-height: 150px; /* Adjust the height as needed */
            overflow-y: auto;  /* Enables vertical scrolling */
            margin-top: 10px;   /* Optional: Adds spacing above the table */
        }

        .priority-columns {
            display: flex;
            justify-content: space-around;
            margin-top: 20px;
        }

        .priority-column {
            width: 30%; /* Ensures the columns are equally spaced */
            text-align: center;
            border: 1px solid #ccc;
            padding: 10px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .priority-column h4 {
            margin-bottom: 10px;
            font-size: 1.2em;
            color: #6C6C6C;
        }

        .priority-column p {
            font-size: 25px;
            color: #1707C4;
        }

        .low {
            border-color: #008000;
        }

        .medium {
            border-color: #FFFF00;
        }

        .high {
            border-color: #ff0000;
        }

        .action-btn.view-details {
            background-color: #007bff; /* Blue */
        }

        /* Base style for all action buttons */
        .action-btn {
            cursor: pointer;
            padding: 3px 3px;
            border-radius: 5px;
            border: none;
            text-decoration: none;
            color: white;
            transition: background-color 0.3s ease;
            font-size: 12px;
        }

        .action-btn.view-details:hover {
            background-color: #0056b3; /* Darker blue on hover */
        }

    </style>
</head>
<body>

<div class="container">
    <!-- Office Space Chart -->
    <div class="chart-container">
        <canvas id="spaceChart"></canvas>
        <div class="availability-info">
            <div class="availability-column">
                <h3 class="availability-header">Available</h3>
                <span id="availableText">Available: 0</span>
            </div>
            <div class="availability-column">
                <h3 class="availability-header">Occupied</h3>
                <span id="occupiedText">Occupied: 0</span>
            </div>
        </div>
    </div>
    
    <!-- Card Column -->
    <div class="card-column">
        <div class="card">
            <h3>Total Active Tenants</h3>
            <div class="card-content">
                <div class="card-animation">
                    <img src="dashboardpic/tenant.png" alt="Tenant Animation">
                </div>
                <div class="card-count">
                    <h1 id="totalTenants"></h1>
                </div>
            </div>
        </div>
        <div class="card">
            <h3>Total Office Spaces</h3>
            <div class="card-content">
                <div class="card-animation">
                    <img src="dashboardpic/offices.png" alt="Office Animation">
                </div>
                <div class="card-count">
                    <h1 id="totalOffices"></h1>
                </div>
            </div>
        </div>
    </div>

    <!-- Revenue Chart -->
    <div class="line-chart-container">
        <canvas id="revenueChart"></canvas>
        <hr>
        <!-- Add a div below the chart to display the total revenue for the current month -->
        <h3 class="revenue-header"></h3>
        <div class="card-content">
            <div class="card-count">
                <h1 id="totalRevenue"></h1>
            </div>
        </div>
        <br>
        <hr>
        <h3 class="revenue-header revenue-this-year"></h3>
        <div class="card-content">
            <div class="card-count">
                <h1 id="totalRevenueThisYear"></h1>
            </div>
        </div>
    </div>
</div>

<div class="container container2">
    <!-- New Table Section for Unpaid and Overdue Payments -->
    <div class="unpaid-overdue-section">
        <h3>Unpaid and Overdue Payments</h3>
        <div class="table-container">
            <table class="payment-table">
                <thead>
                    <tr>
                        <th style="background-color: #1707C4; color: #fff; text-align: center;">Tenant Name</th>
                        <th style="background-color: #1707C4; color: #fff; text-align: center;">Amount Due</th>
                        <th style="background-color: #1707C4; color: #fff; text-align: center;">Due Date</th>
                        <th style="background-color: #1707C4; color: #fff; text-align: center;">Status</th>
                    </tr>
                </thead>
                <tbody id="paymentTableBody">
                </tbody>
            </table>
        </div>
    </div>
    <div class="upcoming-expiration-section">
        <h3>Upcoming Lease Expirations</h3>
        <div class="table-container">
            <table class="payment-table">
                <thead>
                    <tr>
                        <th style="background-color: #1707C4; color: #fff; text-align: center;">Tenant Name</th>
                        <th style="background-color: #1707C4; color: #fff; text-align: center;">Office Space</th>
                        <th style="background-color: #1707C4; color: #fff; text-align: center;">Expiration</th>
                        <th style="background-color: #1707C4; color: #fff; text-align: center;">Status</th>
                    </tr>
                </thead>
                <tbody id="leaseExpirationTableBody">
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="container container2">
    <div class="unresolved-requests-section">
        <h3>Unresolved Requests</h3>
        <div class="table-container">
            <table class="payment-table">
                <thead>
                    <tr>
                        <th style="background-color: #1707C4; color: #fff; text-align: center;">Tenant Name</th>
                        <th style="background-color: #1707C4; color: #fff; text-align: center;">Office Space</th>
                        <th style="background-color: #1707C4; color: #fff; text-align: center;">Request Date</th>
                        <th style="background-color: #1707C4; color: #fff; text-align: center;">Priority</th>
                        <th style="background-color: #1707C4; color: #fff; text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody id="unresolvedRequestTableBody">
                </tbody>
            </table>
        </div>
    </div>

    <div class="service-request-priority">
        <h3>Unresolved Service Request Priority</h3>
        <div class="priority-columns">
            <?php
            include('../includes/database.php');
            // Fetch the count of unresolved requests for each priority level
            $priorityLevels = ['Low', 'Medium', 'High'];
            $priorityCounts = [];

            foreach ($priorityLevels as $priority) {
                $sql = "SELECT COUNT(*) AS count 
                        FROM Request 
                        WHERE Priority = '$priority' AND Status = 'Unresolved'";
                $result = mysqli_query($db_connection, $sql);
                $row = mysqli_fetch_assoc($result);
                $priorityCounts[$priority] = $row['count'] ?? 0;
            }
            ?>

            <div class="priority-column low">
                <h5>Low</h5>
                <p><?php echo $priorityCounts['Low']; ?></p>
            </div>
            <div class="priority-column 2 medium">
                <h5>Medium</h5>
                <p><?php echo $priorityCounts['Medium']; ?></p>
            </div>
            <div class="priority-column 3 high">
                <h5>High</h5>
                <p><?php echo $priorityCounts['High']; ?></p>
            </div>
        </div>
    </div>
</div>

<script>
let chartInstance = null;
let revenueChartInstance = null;

function createCharts(data) {
    const spaceCtx = document.getElementById('spaceChart');
    const revenueCtx = document.getElementById('revenueChart');

    // Get current year and month
    const currentYear = new Date().getFullYear();
    const currentMonth = new Date().getMonth(); // 0-based index (0 for January)
    // Get the current month and format it
    const currentMonthName = new Date().toLocaleString('default', { month: 'long' });

    // Filter revenue data for the current year
    const filteredRevenueData = data.revenue.filter(item => {
        const itemDate = new Date(item.month + '-01'); // Append '-01' to make it a valid date format
        return itemDate.getFullYear() === currentYear;
    });

    // Calculate the total revenue for the current month
    const currentMonthRevenue = filteredRevenueData.filter(item => new Date(item.month + '-01').getMonth() === currentMonth)
        .reduce((total, item) => total + (isNaN(item.revenue) ? 0 : item.revenue), 0);

    // Calculate the total revenue for the current year (with added validation for non-numeric revenue)
    const totalYearRevenue = filteredRevenueData.length > 0
        ? filteredRevenueData.reduce((total, item) => total + (isNaN(item.revenue) ? 0 : item.revenue), 0)
        : 0;

    // Destroy existing charts if they exist
    if (chartInstance) {
        chartInstance.destroy();
    }
    if (revenueChartInstance) {
        revenueChartInstance.destroy();
    }

    // Create space availability chart (pie chart)
    chartInstance = new Chart(spaceCtx, {
        type: 'pie',
        data: {
            labels: ['Available', 'Occupied'],
            datasets: [{
                data: [data.available, data.occupied],
                backgroundColor: ['#1707C4', '#B90000'],
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Office Space Availability'
                }
            }
        }
    });

    // Display available and occupied text below the chart
    document.getElementById('availableText').textContent = `${data.available}`;
    document.getElementById('occupiedText').textContent = `${data.occupied}`;

    // Create revenue chart (line chart) with filtered data
    revenueChartInstance = new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: filteredRevenueData.map(item => item.month),
            datasets: [{
                label: 'Revenue',
                data: filteredRevenueData.map(item => item.revenue),
                borderColor: '#1707C4',
                backgroundColor: 'rgba(23, 7, 196, 0.2)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Monthly Revenue'
                }
            }
        }
    });

    // Display tenant and office space count
    document.getElementById('totalTenants').textContent = data.totalTenants;
    document.getElementById('totalOffices').textContent = data.totalOffices;

    // Display the total revenue for the current month
    document.getElementById('totalRevenue').textContent = 'P' + Number(data.currentMonthRevenue).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');

    document.getElementById('totalRevenueThisYear').textContent = 'P' + Number(data.totalYearRevenue).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');

    // Update the revenue header with the current month
    document.querySelector('.revenue-header').textContent = `Total Revenue for ${currentMonthName}:`;

    // Update the header with the current year
    document.querySelector('.revenue-this-year').textContent = `Total Revenue for ${currentYear}:`;
}

function fetchDataAndCreateCharts() {
    fetch('includes/get_dashboard_info.php')
        .then(response => response.json())
        .then(data => {
            createCharts(data);
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

function createUnpaidOverdueTable(data) {
    const paymentTableBody = document.getElementById('paymentTableBody');
    paymentTableBody.innerHTML = '';  // Clear previous table data
    
    // Get current date for comparison
    const currentDate = new Date();
    
    // Loop through the unpaid and overdue tenants and populate the table
    data.unpaid_overdue_tenants.forEach(tenant => {
        const row = document.createElement('tr');
        
        const tenantNameCell = document.createElement('td');
        tenantNameCell.textContent = tenant.TenantName;
        
        const amountDueCell = document.createElement('td');
        amountDueCell.textContent = 'P' + Number(tenant.AmountDue).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
        amountDueCell.style.textAlign = 'center';
        
        const dueDateCell = document.createElement('td');
        dueDateCell.textContent = tenant.DueDate;
        dueDateCell.style.textAlign = 'center';
        
        const statusCell = document.createElement('td');
        
        // Compare the due date with the current date
        const dueDate = new Date(tenant.DueDate);
        if (dueDate < currentDate) {
            statusCell.textContent = 'Overdue';  // If the due date has passed, set status to "Overdue"
            statusCell.style.color = 'red';  // Make the text red for overdue
        } else {
            statusCell.textContent = 'Unpaid';  // Otherwise, keep it as "Unpaid"
        }
        
        statusCell.style.textAlign = 'center';
        
        row.appendChild(tenantNameCell);
        row.appendChild(amountDueCell);
        row.appendChild(dueDateCell);
        row.appendChild(statusCell);
        
        paymentTableBody.appendChild(row);
    });
}


function fetchUnpaidOverdueTenants() {
    fetch('includes/get_unpaid_info.php')
        .then(response => response.json())
        .then(data => {
            createUnpaidOverdueTable(data);
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

function createLeaseExpirationTable(data) {
    const tableBody = document.getElementById('leaseExpirationTableBody');
    tableBody.innerHTML = '';  // Clear previous table data

    data.lease_expirations.forEach(expiration => {
        const row = document.createElement('tr');
        
        const tenantNameCell = document.createElement('td');
        tenantNameCell.textContent = expiration.FullName;
        
        const officeSpaceCell = document.createElement('td');
        officeSpaceCell.textContent = 'Space No. ' + expiration.OfficeID;
        officeSpaceCell.style.textAlign = 'center';
        
        const expirationDateCell = document.createElement('td');
        expirationDateCell.textContent = expiration.EndDate;
        expirationDateCell.style.textAlign = 'center';
        
        const statusCell = document.createElement('td');
        statusCell.textContent = expiration.Status;
        statusCell.style.textAlign = 'center';
        
        // If status is "Expired", change text color to red
        if (expiration.Status === 'Expired') {
            statusCell.style.color = 'red';
        }

        row.appendChild(tenantNameCell);
        row.appendChild(officeSpaceCell);
        row.appendChild(expirationDateCell);
        row.appendChild(statusCell);
        
        tableBody.appendChild(row);
    });
}


function fetchLeaseExpirations() {
    fetch('includes/get_lease_expiration.php')
        .then(response => response.json())
        .then(data => {
            createLeaseExpirationTable(data);
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

function fetchUnresolvedRequests() {
    fetch('includes/get_unresolved_requests.php')
        .then(response => response.json())
        .then(data => {
            createUnresolvedRequestTable(data);
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

function createUnresolvedRequestTable(data) {
    const tableBody = document.getElementById('unresolvedRequestTableBody');
    tableBody.innerHTML = '';  // Clear previous table data

    data.unresolved_requests.forEach(request => {
        const row = document.createElement('tr');

        const tenantNameCell = document.createElement('td');
        tenantNameCell.textContent = request.FullName;

        const officeSpaceCell = document.createElement('td');
        officeSpaceCell.textContent = request.OfficeID;
        officeSpaceCell.style.textAlign = 'center';

        const requestDateCell = document.createElement('td');
        requestDateCell.textContent = request.RequestDate;
        requestDateCell.style.textAlign = 'center';

        const priorityCell = document.createElement('td');
        priorityCell.textContent = request.Priority;
        priorityCell.style.textAlign = 'center';

        const actionCell = document.createElement('td');
        const actionButton = document.createElement('button');
        actionButton.classList.add('action-btn');
        actionButton.classList.add('view-details');
        actionButton.textContent = 'Details';
        actionButton.onclick = function() {
            viewDetails(request.RequestID);
        };
        actionCell.appendChild(actionButton);

        row.appendChild(tenantNameCell);
        row.appendChild(officeSpaceCell);
        row.appendChild(requestDateCell);
        row.appendChild(priorityCell);
        row.appendChild(actionCell);

        tableBody.appendChild(row);
    });
}

// Create the charts when the content is loaded
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', fetchDataAndCreateCharts);
    document.addEventListener('DOMContentLoaded', fetchUnpaidOverdueTenants);
    document.addEventListener('DOMContentLoaded', fetchLeaseExpirations);
    document.addEventListener('DOMContentLoaded', fetchUnresolvedRequests);
} else {
    fetchDataAndCreateCharts();
    fetchUnpaidOverdueTenants();
    fetchLeaseExpirations();
    fetchUnresolvedRequests();
}

// For cases where the content is loaded dynamically
window.loadPageCallback = fetchDataAndCreateCharts;
window.loadPageCallback = fetchUnpaidOverdueTenants;
window.loadPageCallback = fetchLeaseExpirations;
window.loadPageCallback = fetchUnresolvedRequests;
</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</body>
</html>
