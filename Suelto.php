<?php
require "database.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>
<body>


<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h3 class="mb-0">User List</h3>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th>Contact</th>
                            <th>Gender</th>
                            
                        </tr>
                    </thead>

                    <tbody>
                    <?php
                    if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $genderClass = ($row['Gender'] == 'Male') ? 'primary' : 'danger';
                    ?>
                        <tr>
                            <td><?= $row['id']; ?></td>
                            <td><?= ($row['Name']); ?></td>
                            <td><?= ($row['Email']); ?></td>
                            <td>
                                <span class="text-muted">••••••</span>
                            </td>
                            <td><?= ($row['Contact']); ?></td>
                            <td>
                                <span class="badge bg-<?= $genderClass; ?>">
                                    <?= ($row['Gender']); ?>
                                </span>
                            </td>
                            
                        </tr>
                    <?php
                        }
                    } else {
                        echo "<tr><td colspan='7' class='text-muted'>No records found</td></tr>";
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>





</body>
</html>