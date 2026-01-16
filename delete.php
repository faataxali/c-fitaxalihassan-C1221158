<?php


include 'connection.php';

if (isset($_GET['id'])) {

    $student_ID = $_GET['id']; 

    $query = "DELETE FROM students WHERE id = '$student_ID'";
    $result = $config->query($query);

    if ($result) {
        header("Location: select.php");
        exit;
    } else {
        echo "Delete Failed: " . $config->error;
    }
}



?>