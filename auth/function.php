<?php
    include("../db.php");
    if(isset($_POST['register'])){
        $fullname = $_POST['fullname'];
        $gender = $_POST['gender'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $insertdata = "INSERT INTO `tb_cookie` (`fullname`,`gender`,`email`,`password`)
        values ('$fullname','$gender','$email','$password')";
        $respones = $con->query($insertdata);
        if($respones){
            header('location: login.php');
            echo "Data insert success";
        }else{
            echo "error";
        }
    }

    if(isset($_POST['login'])){
        $email = $_POST['email'];
        $password = $_POST['password'];

        $selectData = "SELECT `email`,`password`,`role` FROM `tb_cookie` WHERE `email`='$email' AND `password`='$password'";

        global $con;
        $respones = $con->query($selectData);
        if($respones->num_rows > 0){
            $row = $respones->fetch_assoc();
            setcookie("is_login",$row['email'],time()+3600,"food");
            setcookie("role",$row['role'],time()+3600,"/");
            if($row['role']==0){
                header('location: ../client/index.php');
            }else{
                header('location: ../dashboard/index.php');
            }
        }else{
            header('location: login.php');
        }
    }
    //60 * 60 = 3600
?>