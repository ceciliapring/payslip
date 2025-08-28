<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Form</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Payroll Calculator</h4>
        </div>
        <div class="card-body">
            <form action="compute.php" method="POST">
                <?php
                if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                    $fullname = $_POST['employee name'];
                    $dayswork = $_POST['days of work'];
                    $dailyrate = $_POST['daily rate'];
                    $grosspay = $_POST['grosspay'];
                    $tax = $_POST['tax'];
                    $sss = $_POST['sss'];
                    $pagibig = $_POST['pagibig'];
                    $cashadvance = $_POST['cash advance'];
                    $totaldeduc = $_POST['totaldeduc'];
                    $netpay = $_POST['netpay'];
                } else {
                    echo "<div class='alert alert-danger'>Invalid request method.</div>";
                }
                
                ?>
                <!-- employee name -->
                <div class="mb-3">
                    <label for="employee name" class="form-label">Employee Name</label>
                    <input type="text" name="employee name" id="employee name" class="form-control" placeholder="Enter your full name" required>
                </div>

                <!-- days of work -->
                <div class="mb-3">
                    <label for="days of work" class="form-label">Total Days of Work</label>
                    <input type="days of work" name="days of work" id="days of work" class="form-control" placeholder=" Total Days of Work" required>
                </div>

                <!-- daily rate -->
                <div class="mb-3">
                    <label for="daily rate" class="form-label">Daily Rate</label>
                    <input type="daily rate" id="daily rate" class="form-control" rows="2" placeholder="Enter your Daily Rate" required>
                </div>

                <!-- cash advance -->
                <div class="mb-3">
                    <label for="cash advance" class="form-label">Cash Advance</label>
                    <input type="cash advance" id="cash advance" class="form-control" rows="2" placeholder="Enter your Cash Advance" required>
                </div>
                </div>

                <!-- Generate Payslip -->
                <div class="text-end">
                    <button type="submit" class="btn btn-success">Generate Payslip</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>