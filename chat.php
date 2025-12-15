<?php/*
$dns="mysql:host=localhost;dbname=mohamed";
$user="root";
$pass="";
try{
    $Connect_with_mohamed= new PDO($dns,$user,$pass);
  
}catch(PDOException $E){
    echo "Failed " . $E->getMessage();
    
}
*/ 
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
<?php
if($_SERVER["REQUEST_METHOD"]==="POST" && isset($_POST["degree"])){
  $name=htmlspecialchars($_POST["username"]);
  $mark=$_POST["degree"];
  if(is_numeric($mark)){
    if($mark>=0 && $mark<=100 ){
      if($mark>=85)$print="عسل";
      elseif($mark>=60)$print="حلو";
      elseif($mark>=50)$print="وحش";
      else $print = " ساقط";
       $Coupon= ($mark>=50)? "You Have a discount 10%" : "No discount";
    echo "Welcome : " . $name . "<br>";
    echo "Your degree : " .$mark ." (".$print.")". "<br>";
    echo "Your discount :" .$Coupon;
    }else{
      echo "YOU SHOULD WRITE A NUMDER BETWEEN 0 : 100";
    }
  }else{
    echo "you should write a number" ;
  }
}

?> 
 <form action="" method="post">
    <input type="text" name="username">
    <input type="number" name="degree">
    <input type="submit" value="send">
 </form>

</body>
</html>

?>
<?php

// class car {
//  private $Name="bdfdfbdf";
//  public $Model;
//  public $Color;
//  public function display($path){
//    $Name = $path;

//  }
//  public function pp(){
//   echo $this->Name;

//  }
// }
// $bmw = new car();
// $bmw-> display("mohamed");
// $bmw->pp();


// explain => define()chat 
//Abo_zied with Eslam
//search about error and waring 
//search about compile time and runtime





// $start_work = date_create("09:00:00");
// $End_work = date_create("05:00:00");
// $Now_time = date_create(" ", timezone_open("Africa/Cairo"));
 
// $diff=date_diff($start_work,$Now_time);



// echo "<pre>";
// print_r($diff);
// echo "</pre>";
// echo  $diff->h;
   

// if ($_SERVER["REQUEST_METHOD"] == "POST") {
//     if (!empty($_POST["hour"]=="start")) {
//         echo  "Start_Work : ".date_format($start_work,"H:i:s")."<br>" ;
//         echo "Now_Time : ".date_format($Now_time,"H:i:s")."<br>" ;
//         $diff = date_diff($start_work, $Now_time);
//         echo "You Late ::   ". $diff->format('%H:%i:%s');
//     }elseif(!empty($_POST["hour"]=="finsh")){

//     }
// }
?>

<!-- <form action="" method="POST">
    <input type="text" name="hour">
    <input type="submit" value="Send">
</form> -->
