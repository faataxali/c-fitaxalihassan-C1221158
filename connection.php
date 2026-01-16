<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php

    $config= new mysqli(hostname: "localhost", username: "root", password: "", database: "ca227" );
   

    if($config-> connect_error){
        
        echo $config->error;
    }
    else{
       
    }
?>

</body>
</html> 