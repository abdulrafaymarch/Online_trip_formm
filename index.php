
<?php
$insert = false;
if (isset($_POST['name'])){
    $submit = true;
$_SERVER = "localhost";
$username = "root";
$password = "";

$con = mysqli_connect(   $_SERVER,$username, $password);



if(!$con){
    die("connection to this database failed due to ". 
    mysqli_connect_error());
}
//  echo "success concting to the db";

$name =$_POST['name'];
$gender= $_POST['gender'] ;
$age = $_POST ['age'] ;
$email = $_POST['email'];
$phone = $_POST ['phone'];
$desc = $_POST ['desc'];
$sql = "INSERT INTO `trip` . `trip` ( `name`, `age`, `gender`, `email`, `phone`, `other`, `dt`) VALUES ('$name', 
'$age', '$gender', '$email', '$phone', '$desc ', current_timestamp());";
// echo $sql;


if($con->query($sql) == true){
    // echo "sucessfully insertes";
    $insert = true;
}
else{
    echo "ERROR: $sql <br> $con->error";
$not_insert = true;
}
$con->close();
}




?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playwrite+IN:wght@100..400&display=swap" rel="stylesheet">
   
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
<style>
    *{
        margin: 0px;
        padding: 0px;
        box-sizing: border-box;

    }
    
    
    .container{
        max-width: 80%;
        padding: 34px;
       margin: auto;
    }
    
    h1,p{
        text-align: center;

    }
    input , textarea{
        width: 80%;
        padding: 7px;
        margin: 11px;
        border: 2px solid black;
        outline: none;
        border-radius: 10px; 
        
    
    }
    p{
        font-size: 17px;
    }
    form{
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
    }
  .btn{
      color: aliceblue;
background-color: blueviolet;
padding: 8px 12px;
font-size: 20px;
 border:2px solid rgb(252, 250, 250) ;
 border-radius: 14px;
 cursor: pointer;
  }


  .pg{

    width: 100%;
    position: absolute;
    z-index: -1;
    opacity: 0.6;

  }




  .sumit{
      color: green ;
      
      
  font-family: "Playwrite IN", serif;
  }
  
</style>

</head>
<body>



    
    <img class="pg" src="pg.jpg" alt="Rafay University">
    <div class="container">

        <h1>Welcome To Rafay University US Trip From</h1>
        <p>Enter your details and sumbit this form to confrim your participation in the trip</p>
<?php
if($insert == true){
echo "<p class = 'sumit'>Thanks for submitting your form. we are happy to see your joinjng us for the US trip </p>";
}
?>


        <form action="index.php" method="post">

<input type="text" name="name" id="name" placeholder="Enter Your 
name">
<input type="text" name="age" id="age" placeholder="Enter Your
 age">
<input type="text" name="gender" id="gender" placeholder="Enter Your
 gender">
<input type="text" name="email" id="email" placeholder="Enter Your 
email">
<input type="text" name="phone" id="phone" placeholder="Enter Your
phone Number">
<textarea name="desc" id="desc" cols="30" rows="10" 
placeholder="Enter Other Information"></textarea>
<button  class="btn">Sumit</button>

        </form>
    </div>
    <script src="index.js"></script>
</body>
</html>
