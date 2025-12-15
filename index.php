<?php
session_start();
$admins_list = [
    'Admin' => 'secure123',
    'Manager' => 'office456'
];
function valudate($user,$pass,$array){
   $users = [
    "Mohamed" => "123",   
    "Ahmed"   => "2020",  
    "Sara"    => "555"    ]; 
    $new_users=[...$users , ...$array];
    $errors=[];
    if(empty($user)) {
        $errors[]="Please Write Your Name ";
    }
    if(empty($pass) ){
        $errors[]="Please Write Your password ";
    }
    if(empty($errors)){

    
        if(isset($new_users[$user])){
            if($new_users[$user]==$pass){

           
            }else{
                $errors[]="not there ";
            }
        }else{
            $errors[]="not there ";
        }
    }
      if(!empty($errors)){
        foreach($errors as $error ){
            echo $error ."<br>";
        }
    }
}
if($_SERVER["REQUEST_METHOD"] === "POST"){

    $input_user = $_POST["user"]??"";
    $input_pass = $_POST["pass"]??"";
    $errors = valudate($input_user,$input_pass,$admins_list);
    if(empty($errors)){
        $_SESSION["name"]=$_POST["user"];
        
        header("Location:home.php");

        exit();
    }
}
    
    


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login System</title>
</head>
<body> 
    <form action="" method="POST">
        <input type="text" name="user" placeholder="User Name">
        <input type="number" name="pass" placeholder="Password">
        <input type="submit" value="Login">
    </form>
</body>
</html>