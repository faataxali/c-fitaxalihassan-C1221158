<?php


if (isset($_POST['select'])) {
    header("Location: select.php");
    exit;
}

include 'connection.php';




if(isset($_POST['insert'])){

$student_ID = $_POST['student_id'];
$student_Name = $_POST['student_name'];
$student_Age = $_POST['student_age'];
$student_Phone = $_POST['student_phone'];
$student_Address = $_POST['student_address'];

$query = "INSERT INTO students(id,name,age,phone,address) VALUES ('$student_ID', '$student_Name', '$student_Age', '$student_Phone', '$student_Address')";


$result = $config->query($query);

if($result){
    echo "Successfully Registered";
}else{
    $config->error;
}

}


?>