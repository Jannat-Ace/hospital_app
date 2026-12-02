<?php
include "db.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['submit'])) {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $blood_group = $_POST['blood_group'];
    $phone = $_POST['phone'];
    $emergency = $_POST['emergency'];
    $address = $_POST['address'];
    $reg_date = $_POST['reg_date'];

    $sql = "INSERT INTO `patients` (`First_Name`, `Last_Name`, `DOB`, `Gender`, `Blood_Group`, `Phone_Number`, `Emergency_Contact`, `Address`, `Registration_Date`) 
            VALUES ('$firstname', '$lastname', '$dob', '$gender', '$blood_group', '$phone', '$emergency', '$address', '$reg_date')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Patient added successfully!'); window.location.href='view.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Patient</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-4 mb-5">
        <h2>Add New Patient</h2>
        <form action="" method="POST">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>First Name:</label>
                        <input type="text" class="form-control" name="firstname" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Last Name:</label>
                        <input type="text" class="form-control" name="lastname" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Date of Birth:</label>
                        <input type="date" class="form-control" name="dob" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Gender:</label><br>
                        <input type="radio" name="gender" value="Male" required> Male
                        <input type="radio" name="gender" value="Female"> Female
                        <input type="radio" name="gender" value="Other"> Other
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Blood Group:</label>
                        <select class="form-control" name="blood_group" required>
                            <option value="">Select...</option>
                            <option value="A+">A+</option>
                            <option value="A-">A-</option>
                            <option value="B+">B+</option>
                            <option value="B-">B-</option>
                            <option value="O+">O+</option>
                            <option value="O-">O-</option>
                            <option value="AB+">AB+</option>
                            <option value="AB-">AB-</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Phone Number:</label>
                        <input type="text" class="form-control" name="phone" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Emergency Contact:</label>
                        <input type="text" class="form-control" name="emergency" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Registration Date:</label>
                        <!-- Defaults to today's date -->
                        <input type="date" class="form-control" name="reg_date" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Address:</label>
                <textarea class="form-control" name="address" rows="3" required></textarea>
            </div>

            <input type="submit" name="submit" value="Submit" class="btn btn-primary">
            <a href="view.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>