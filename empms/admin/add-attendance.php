<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'include/config.php';

$msg = "";
$errormsg = "";

if (isset($_POST['submit'])) {

    $employee_id = $_POST['employee_id'];
    $attendance_date = $_POST['attendance_date'];
    $status = $_POST['status'];

    if (empty($employee_id)) {
        $errormsg = "Please select employee";
    } elseif (empty($attendance_date)) {
        $errormsg = "Please select attendance date";
    } else {

        // Prevent duplicate attendance
        $checkSql = "SELECT id FROM tblattendance 
                     WHERE employee_id = :employee_id 
                     AND attendance_date = :attendance_date";
        $checkQuery = $dbh->prepare($checkSql);
        $checkQuery->bindParam(':employee_id', $employee_id, PDO::PARAM_INT);
        $checkQuery->bindParam(':attendance_date', $attendance_date, PDO::PARAM_STR);
        $checkQuery->execute();

        if ($checkQuery->rowCount() > 0) {
            $errormsg = "Attendance already marked for this date";
        } else {

            $sql = "INSERT INTO tblattendance (employee_id, attendance_date, status)
                    VALUES (:employee_id, :attendance_date, :status)";
            $query = $dbh->prepare($sql);
            $query->bindParam(':employee_id', $employee_id, PDO::PARAM_INT);
            $query->bindParam(':attendance_date', $attendance_date, PDO::PARAM_STR);
            $query->bindParam(':status', $status, PDO::PARAM_STR);

            if ($query->execute()) {
                $msg = "Attendance added successfully";
            } else {
                $errormsg = "Attendance not added";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Employee Management System</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="../css/main.css">
    <link rel="stylesheet" type="text/css"
        href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body class="app sidebar-mini rtl">

    <?php include 'include/header.php'; ?>
    <div class="app-sidebar__overlay" data-toggle="sidebar"></div>
    <?php include 'include/sidebar.php'; ?>

    <main class="app-content">
        <div class="row">
            <div class="col-md-12">
                <div class="tile">
                    <h2 align="center">Add Attendance</h2>
                    <hr />

                    <!-- Success Message -->
                    <?php if ($msg) { ?>
                        <div class="alert alert-success">
                            <strong>Success!</strong> <?php echo htmlentities($msg); ?>
                        </div>
                    <?php } ?>

                    <!-- Error Message -->
                    <?php if ($errormsg) { ?>
                        <div class="alert alert-danger">
                            <strong>Error!</strong> <?php echo htmlentities($errormsg); ?>
                        </div>
                    <?php } ?>

                    <div class="tile-body">
                        <form method="post" class="row">

                            <!-- Employee -->
                            <div class="form-group col-md-6">
                                <label class="control-label">Employee Name</label>
                                <select name="employee_id" class="form-control" required>
                                    <option value="">-- Select Employee --</option>
                                    <?php
                                    $stmt = $dbh->prepare("SELECT id, EmpId, fname, lname FROM tblemployee ORDER BY fname");
                                    $stmt->execute();
                                    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                    foreach ($employees as $emp) {
                                        echo "<option value='{$emp['id']}'>
                          {$emp['fname']} {$emp['lname']} ({$emp['EmpId']})
                          </option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Date -->
                            <div class="form-group col-md-6">
                                <label class="control-label">Attendance Date</label>
                                <input type="date" name="attendance_date" class="form-control" required>
                            </div>

                            <!-- Status -->
                            <div class="form-group col-md-6">
                                <label class="control-label">Status</label>
                                <select name="status" class="form-control">
                                    <option value="Present">Present</option>
                                    <option value="Absent">Absent</option>
                                </select>
                            </div>

                            <!-- Submit -->
                            <div class="form-group col-md-4 align-self-end">
                                <input type="submit" name="submit" class="btn btn-primary" value="Submit">
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="../js/jquery-3.2.1.min.js"></script>
    <script src="../js/popper.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="../js/main.js"></script>
    <script src="../js/plugins/pace.min.js"></script>

</body>

</html>