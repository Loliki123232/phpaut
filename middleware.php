<?php
if(!$_COOKIE['islogin'])
{
    header('Location: /phplearn4/index.php');
    exit;
}
?>