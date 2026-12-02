<?php
include "./db.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM patients";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Patient Management</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
    <style>
        .table-responsive { margin-top: 20px; }
        /* Make the table scroll horizontally on small screens */
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
            <h2>Patient Records</h2>
            <div>
                <span>Welcome, <b><?php echo $_SESSION['username']; ?></b></span>
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>DOB</th>
                        <th>Gender</th>
                        <th>Blood Group</th>
                        <th>Phone</th>
                        <th>Emergency Contact</th>
                        <th>Address</th>
                        <th>Reg. Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                    ?>
                            <tr>
                                <td><?php echo $row['ID']; ?></td>
                                <td><?php echo $row['First_Name']; ?></td>
                                <td><?php echo $row['Last_Name']; ?></td>
                                <td><?php echo $row['DOB']; ?></td>
                                <td><?php echo $row['Gender']; ?></td>
                                <td><?php echo $row['Blood_Group']; ?></td>
                                <td><?php echo $row['Phone_Number']; ?></td>
                                <td><?php echo $row['Emergency_Contact']; ?></td>
                                <td><?php echo $row['Address']; ?></td>
                                <td><?php echo $row['Registration_Date']; ?></td>
                                <td>
                                    <a class="btn btn-info btn-sm" href="update.php?id=<?php echo $row['ID']; ?>">Edit</a>
                                    <a class="btn btn-danger btn-sm" href="delete.php?id=<?php echo $row['ID']; ?>" onclick="return confirm('Are you sure you want to delete this patient?');">Delete</a>
                                </td>
                            </tr>
                    <?php   
                        }
                    } else {
                        echo "<tr><td colspan='11' class='text-center'>No patients found.</td></tr>";
                    }
                    $conn->close();
                    ?>
                </tbody>
            </table>
        </div>
        <a class="btn btn-warning mb-5" href="form.php"><b>Add New Patient</b></a>
    </div>
</body>
</html>