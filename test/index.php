<?php 
session_start();

// تأكدنا أن البيانات وصلت
if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["user"]) && isset($_POST["pass"])){
    
    // تصحيح: استخدام == للمقارنة بدلاً من =
    if($_POST["user"] == "Mohamed" && $_POST["pass"] == "123"){
       
        $_SESSION["user"] = $_POST["user"];
        
        // هنا التوجيه اللي كنت عايزه
        header("Location: home.php"); 
        exit(); 
        
    } else {
        echo "الباسورد أو الاسم غلط";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <form action="" method="POST">
        <input type="text" name="user">
        <input type="number" name="pass">
        <input type="submit" value="دخول">
    </form>
</body>
</html>