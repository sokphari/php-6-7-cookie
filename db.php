<?php
    try{
        $con = new mysqli("localhost","root","","db_cookie");
    }catch(Exception $e){
        echo "" .$e->getMessage();
    }
?>