<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container ">

    <div class="row justify-content-center mt-5">

        <div class="col_sm-8 ">

        <h1 class="text-center mb-4 fw-bold text-success">
               Registered Students
            </h1>

        <div class="card">
            <div class="card-body">

                <form action="insert.php" method="POST">
                    <div class="form-group m-3">
                        <label for="" class="form-label"><b>Student ID</b></label>
                        <input type="text" name="student_id" id="" class="form-control" placeholder ="Enter your student ID">
                    </div>

                    <div class="form-group m-3">
                       <label for="" class="form-label"><b>Student Name</b></label>
                        <input type="text" name="student_name" id="" class="form-control" placeholder ="Enter your student Name">
                    </div>

                <div class="form-group m-3">
                        <label for="" class="form-label"><b>Student Age</b></label>
                        <input type="text" name="student_age" id="" class="form-control" placeholder ="Enter your student Age">
                    </div>

                    <div class="form-group m-3">
                       <label for="" class="form-label"><b>Student Phone</b></label>
                        <input type="text" name="student_phone" id="" class="form-control" placeholder ="Enter your student Phone">
                    </div>

                    <div class="form-group m-3">
                        <label for="" class="form-label"><b>Student Address</b></label>
                        <input type="text" name="student_address" id="" class="form-control" placeholder ="Enter your student Address">
                    </div>

                    
                        <button type="submit" class="btn btn-success   m-3" name="insert"><b>Save </b></button>
                       
                        <button type="submit" class="btn btn-danger    m-3" name = "select"><b>List </b></button>

                </form>
            </div>
        </div>
        </div>
    </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
