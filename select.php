<?php


include 'connection.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Information List</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }
        table {
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
        }
        tbody tr:hover {
            background-color: #eef4ff;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <h1 class="text-center mb-4 fw-bold text-success">
                Students Information
            </h1>

            <table class="table table-bordered table-hover text-center align-middle shadow">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                $query = "SELECT * FROM students";
                $result = $config->query($query);

                if ($result) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>{$row['id']}</td>";
                        echo "<td>{$row['name']}</td>";
                        echo "<td>{$row['age']}</td>";
                        echo "<td>{$row['phone']}</td>";
                        echo "<td>{$row['address']}</td>";
                        echo "<td>

                            
                       <a href='update.php?id={$row['id']}' class='btn btn-sm btn-info me-1'>
                                    Update
                                </a>
                                <a href='delete.php?id={$row['id']}'
                                   class='btn btn-sm btn-danger'
                                   onclick=\"return confirm('Are you sure you want to delete?')\">
                                    Delete
                                </a>



                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>Error: {$config->error}</td></tr>";
                }
                ?>
                </tbody>

            </table>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
