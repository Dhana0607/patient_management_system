<?php

include '../config/db.php';

$message = "";

if (isset($_POST['submit'])) {

    $patient_name = trim($_POST['patient_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $age = trim($_POST['age']);
    $gender = trim($_POST['gender']);
    $diagnosis = trim($_POST['diagnosis']);

    // Validation

    if (
        empty($patient_name) ||
        empty($email) ||
        empty($phone) ||
        empty($age) ||
        empty($gender) ||
        empty($diagnosis)
    ) {

        $message = "<div class='alert alert-danger'>All fields are required.</div>";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "<div class='alert alert-danger'>Invalid email format.</div>";

    } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {

        $message = "<div class='alert alert-danger'>Phone must contain 10 digits.</div>";

    } else {

        // Check unique email

        $check_email = "SELECT * FROM patients WHERE email='$email'";
        $check_result = mysqli_query($conn, $check_email);

        if (mysqli_num_rows($check_result) > 0) {

            $message = "<div class='alert alert-danger'>Email already exists.</div>";

        } else {

            $query = "INSERT INTO patients 
            (patient_name, email, phone, age, gender, diagnosis)
            VALUES
            ('$patient_name', '$email', '$phone', '$age', '$gender', '$diagnosis')";

if (mysqli_query($conn, $query)) {

header("Location: list.php");
exit();

} else {

$message = "<div class='alert alert-danger'>Error adding patient.</div>";
}
        }
    }
}

include '../includes/header.php';

?>

<h2 class="mb-4">Add New Patient</h2>

<?php echo $message; ?>

<div class="form-container">

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Patient Name</label>
            <input type="text" name="patient_name" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Age</label>
            <input type="number" name="age" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Gender</label>

            <select name="gender" class="form-select">
                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Diagnosis</label>
            <textarea name="diagnosis" class="form-control"></textarea>
        </div>

        <button type="submit" name="submit" class="btn btn-primary">
            Add Patient
        </button>

        <a href="list.php" class="btn btn-secondary">
            Back
        </a>

    </form>

</div>

<?php include '../includes/footer.php'; ?>