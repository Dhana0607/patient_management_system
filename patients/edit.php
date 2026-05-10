<?php

include '../config/db.php';

$id = $_GET['id'];

$query = "SELECT * FROM patients WHERE id = $id";
$result = mysqli_query($conn, $query);

$patient = mysqli_fetch_assoc($result);

$message = "";

if (isset($_POST['update'])) {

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

        // Check duplicate email excluding current patient

        $check_email = "SELECT * FROM patients 
                        WHERE email='$email' AND id != $id";

        $check_result = mysqli_query($conn, $check_email);

        if (mysqli_num_rows($check_result) > 0) {

            $message = "<div class='alert alert-danger'>Email already exists.</div>";

        } else {

            $update_query = "UPDATE patients SET
                patient_name='$patient_name',
                email='$email',
                phone='$phone',
                age='$age',
                gender='$gender',
                diagnosis='$diagnosis'
                WHERE id=$id";

            if (mysqli_query($conn, $update_query)) {

                header("Location: list.php");
                exit();

            } else {

                $message = "<div class='alert alert-danger'>Update failed.</div>";
            }
        }
    }
}

include '../includes/header.php';

?>

<h2 class="mb-4">Edit Patient</h2>

<?php echo $message; ?>

<div class="form-container">

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Patient Name</label>

            <input type="text"
                   name="patient_name"
                   class="form-control"
                   value="<?php echo $patient['patient_name']; ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>

            <input type="email"
                   name="email"
                   class="form-control"
                   value="<?php echo $patient['email']; ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Phone</label>

            <input type="text"
                   name="phone"
                   class="form-control"
                   value="<?php echo $patient['phone']; ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Age</label>

            <input type="number"
                   name="age"
                   class="form-control"
                   value="<?php echo $patient['age']; ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Gender</label>

            <select name="gender" class="form-select">

                <option value="Male"
                    <?php if($patient['gender'] == 'Male') echo 'selected'; ?>>
                    Male
                </option>

                <option value="Female"
                    <?php if($patient['gender'] == 'Female') echo 'selected'; ?>>
                    Female
                </option>

                <option value="Other"
                    <?php if($patient['gender'] == 'Other') echo 'selected'; ?>>
                    Other
                </option>

            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Diagnosis</label>

            <textarea name="diagnosis"
                      class="form-control"><?php echo $patient['diagnosis']; ?></textarea>
        </div>

        <button type="submit" name="update" class="btn btn-primary">
            Update Patient
        </button>

        <a href="list.php" class="btn btn-secondary">
            Back
        </a>

    </form>

</div>

<?php include '../includes/footer.php'; ?>