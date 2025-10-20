<?php   
    setcookie("islogin",true,0);
    setcookie("email",$_POST["email"],0);
    header("Location: /phplearn4/index.php");
    exit;
?>