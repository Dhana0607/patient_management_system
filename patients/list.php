<?php

include '../config/db.php';
include '../includes/header.php';
$search = "";
$sort = "";

$query = "SELECT * FROM patients WHERE 1";

// Search

    if (isset($_GET['search']) && !empty($_GET['search'])) {

        $search = $_GET['search'];

        $query .= " AND (
            patient_name LIKE '%$search%'
            OR diagnosis LIKE '%$search%'
        )";
    }

    if (isset($_GET['sort'])) {

        $sort = $_GET['sort'];

        if ($sort == "name_asc") {

            $query .= " ORDER BY patient_name ASC";

        } elseif ($sort == "name_desc") {

            $query .= " ORDER BY patient_name DESC";

        } elseif ($sort == "age_asc") {

            $query .= " ORDER BY age ASC";

        } elseif ($sort == "age_desc") {

            $query .= " ORDER BY age DESC";
        }

    } else {

        $query .= " ORDER BY id DESC";
    }
    $records_per_page = 5;
    // Current page
    $page = 1;
    
    if (isset($_GET['page'])) {
    
        $page = $_GET['page'];
    }
    // Starting record
    
    $start_from = ($page - 1) * $records_per_page;
    // Total records query
    
    $total_query = mysqli_query($conn, $query);
    
    $total_records = mysqli_num_rows($total_query);
    
    $total_pages = ceil($total_records / $records_per_page);
    // Add LIMIT
    
    $query .= " LIMIT $start_from, $records_per_page";
    $result = mysqli_query($conn, $query);

?>

<h2 class="mb-4">Patients List</h2>
<form method="GET" class="mb-3">

    <div class="row g-2">

        <div class="col-md-6">
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Search by patient name or diagnosis"
                   value="<?php echo $search; ?>">
        </div>

        <div class="col-md-4">

            <select name="sort" class="form-select">

                <option value="">Sort By</option>

                <option value="name_asc"
                    <?php if($sort == 'name_asc') echo 'selected'; ?>>
                    Patient Name (A-Z)
                </option>

                <option value="name_desc"
                    <?php if($sort == 'name_desc') echo 'selected'; ?>>
                    Patient Name (Z-A)
                </option>

                <option value="age_asc"
                    <?php if($sort == 'age_asc') echo 'selected'; ?>>
                    Age (Ascending)
                </option>

                <option value="age_desc"
                    <?php if($sort == 'age_desc') echo 'selected'; ?>>
                    Age (Descending)
                </option>

            </select>

        </div>

        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">
                Apply
            </button>
        </div>

    </div>

</form>
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Patient Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Diagnosis</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>

        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['patient_name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td><?php echo $row['age']; ?></td>
            <td><?php echo $row['gender']; ?></td>
            <td><?php echo $row['diagnosis']; ?></td>

            <td>
                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">
                    Edit
                </a>

                <a href="delete.php?id=<?php echo $row['id']; ?>" 
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Are you sure?')">
                    Delete
                </a>
            </td>
        </tr>

        <?php } ?>

    </tbody>
</table>

<nav>

    <ul class="pagination justify-content-center">

        <!-- Previous -->

        <?php if($page > 1) { ?>

            <li class="page-item">

                <a class="page-link"
                   href="?page=<?php echo ($page - 1); ?>&search=<?php echo $search; ?>&sort=<?php echo $sort; ?>">
                    Previous
                </a>

            </li>

        <?php } ?>

        <?php for($i = 1; $i <= $total_pages; $i++) { ?>

            <li class="page-item <?php if($page == $i) echo 'active'; ?>">

                <a class="page-link"
                   href="?page=<?php echo $i; ?>&search=<?php echo $search; ?>&sort=<?php echo $sort; ?>">

                    <?php echo $i; ?>

                </a>

            </li>

        <?php } ?>
        <!-- Next -->
        <?php if($page < $total_pages) { ?>

            <li class="page-item">

                <a class="page-link"
                   href="?page=<?php echo ($page + 1); ?>&search=<?php echo $search; ?>&sort=<?php echo $sort; ?>">
                    Next
                </a>

            </li>

        <?php } ?>

    </ul>

</nav>
<?php include '../includes/footer.php'; ?>