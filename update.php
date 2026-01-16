<?php

include 'connection.php';


$student = null;

if (isset($_GET['id'])) {
  $id = (int)$_GET['id'];
  $query = "SELECT * FROM students WHERE id=$id";
  $r = $config->query($query);
  if ($r ) {
    $student = $r->fetch_assoc();
  }
}


if (isset($_POST['update'])) {

  $student_ID      = (int)$_POST['student_id'];
  $student_Name    = $_POST['student_name'];
  $student_Age     = $_POST['student_age'];
  $student_Phone   = $_POST['student_phone'];
  $student_Address = $_POST['student_address'];

  $query = "UPDATE students 
            SET name='$student_Name', age='$student_Age', phone='$student_Phone', address='$student_Address'
            WHERE id='$student_ID'";

  $result = $config->query($query);

  if ($result) {
    header("location: select.php");
    exit;
  } else {
    echo "Update Failed";
  }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
</head>
<body>
    

<div class="container ">

    <div class="row justify-content-center mt-5">

        <div class="col_sm-8 ">

        <h1 class="text-center mb-4 fw-bold text-success">
                Update Information 
            </h1>

        <div class="card">
            <div class="card-body">

               
                <form action="update.php" method="POST">

            
            <input type="hidden" name="student_id" value="<?php echo $student['id']; ?>">

            <div class="form-group m-3">
              <label class="form-label">Student Name</label>
              <input type="text" name="student_name" class="form-control"
                     value="<?php echo $student['name']; ?>">
            </div>

            <div class="form-group m-3">
              <label class="form-label">Student Age</label>
              <input type="text" name="student_age" class="form-control"
                     value="<?php echo $student['age']; ?>">
            </div>

            <div class="form-group m-3">
              <label class="form-label">Student Phone</label>
              <input type="text" name="student_phone" class="form-control"
                     value="<?php echo $student['phone']; ?>">
            </div>

            <div class="form-group m-3">
              <label class="form-label">Student Address</label>
              <input type="text" name="student_address" class="form-control"
                     value="<?php echo $student['address']; ?>">
            </div>

            <button type="submit" name="update" class="btn btn-success m-3">
              <b>Update</b>
            </button>

          </form>

            </div>
        </div>
        </div>
    </div>

    </div>

 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
