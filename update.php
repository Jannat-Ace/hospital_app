<?php
include "db.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['update'])) {
    $id = $_POST['user_id'];
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $blood_group = $_POST['blood_group'];
    $phone = $_POST['phone'];
    $emergency = $_POST['emergency'];
    $address = $_POST['address'];
    $reg_date = $_POST['reg_date'];

    $sqlup = "UPDATE `patients` SET 
                `First_Name`='$firstname', 
                `Last_Name`='$lastname', 
                `DOB`='$dob', 
                `Gender`='$gender', 
                `Blood_Group`='$blood_group', 
                `Phone_Number`='$phone', 
                `Emergency_Contact`='$emergency', 
                `Address`='$address',
                `Registration_Date`='$reg_date'
              WHERE `ID`='$id'";

    if ($conn->query($sqlup) === TRUE) {
        echo "<script>alert('Record updated successfully.'); window.location.href='view.php';</script>";
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

if (isset($_GET['id'])) {
    $user_id = $_GET['id'];
    $sql = "SELECT * FROM `patients` WHERE `ID`='$user_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $first_name = $row['First_Name'];
        $lastname = $row['Last_Name'];
        $dob = $row['DOB'];
        $gender = $row['Gender'];
        $blood_group = $row['Blood_Group'];
        $phone = $row['Phone_Number'];
        $emergency = $row['Emergency_Contact'];
        $address = $row['Address'];
        $reg_date = $row['Registration_Date'];
        $id = $row['ID'];
    } else {
        header('Location: view.php');
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Patient</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-4 mb-5">
        <h2>Update Patient Information</h2>
        <form action="" method="post">
            <input type="hidden" name="user_id" value="<?php echo $id; ?>">
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>First Name:</label>
                        <input type="text" class="form-control" name="firstname" value="<?php echo $first_name; ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Last Name:</label>
                        <input type="text" class="form-control" name="lastname" value="<?php echo $lastname; ?>" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Date of Birth:</label>
                        <input type="date" class="form-control" name="dob" value="<?php echo $dob; ?>" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Gender:</label><br>
                        <input type="radio" name="gender" value="Male" <?php if ($gender == 'Male') echo "checked"; ?>> Male
                        <input type="radio" name="gender" value="Female" <?php if ($gender == 'Female') echo "checked"; ?>> Female
                        <input type="radio" name="gender" value="Other" <?php if ($gender == 'Other') echo "checked"; ?>> Other
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Blood Group:</label>
                        <select class="form-control" name="blood_group" required>
                            <option value="A+" <?php if ($blood_group == 'A+') echo "selected"; ?>>A+</option>
                            <option value="A-" <?php if ($blood_group == 'A-') echo "selected"; ?>>A-</option>
                            <option value="B+" <?php if ($blood_group == 'B+') echo "selected"; ?>>B+</option>
                            <option value="B-" <?php if ($blood_group == 'B-') echo "selected"; ?>>B-</option>
                            <option value="O+" <?php if ($blood_group == 'O+') echo "selected"; ?>>O+</option>
                            <option value="O-" <?php if ($blood_group == 'O-') echo "selected"; ?>>O-</option>
                            <option value="AB+" <?php if ($blood_group == 'AB+') echo "selected"; ?>>AB+</option>
                            <option value="AB-" <?php if ($blood_group == 'AB-') echo "selected"; ?>>AB-</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Phone Number:</label>
                        <input type="text" class="form-control" name="phone" value="<?php echo $phone; ?>" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Emergency Contact:</label>
                        <input type="text" class="form-control" name="emergency" value="<?php echo $emergency; ?>" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Registration Date:</label>
                        <input type="date" class="form-control" name="reg_date" value="<?php echo $reg_date; ?>" required>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Address:</label>
                <textarea class="form-control" name="address" rows="3" required><?php echo $address; ?></textarea>
            </div>

            <input type="submit" class="btn btn-primary" value="Update" name="update">
            <a href="view.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>