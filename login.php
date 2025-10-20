<?php
if($_POST)
{
    echo $_POST['email'] . '<br>';
    echo $_POST['pass'] . '<br>';
    echo $_POST['remember'] . '<br>';
    if($_POST['email']=='test@mail.ru' &&
    $_POST['pass']=='qwerty'){
        $remember=600;
        if($_POST['remember'])
        {
            $remember=999999999;
        }
        setcookie("islogin",true,time()+$remember);
        setcookie("email",$_POST["email"],time()+$remember);
        header("Location: /phplearn4/privacy.php");
        exit;
    }
}
header("Location: /phplearn4/index.php");
    exit;
?>