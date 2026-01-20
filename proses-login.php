<?php
session_start();
include "koneksi.php";
$Username = $koneksi->real_escape_string($_POST['Username']); 
$Password = $koneksi->real_escape_string(md5($_POST['Password']));

$sql=$koneksi->query("SELECT * FROM user WHERE Username= '$Username' and Password='$Password'");
$row= $sql->fetch_assoc();
$result= $sql->num_rows;

if ($result==TRUE)
{
    $user_id=$row['User_id'];
    $token=md5($Username.$Password);
    date_default_timezone_set('Asia/Jakarta');
    //$last_login=date('Y-m-d H:i:s');
    $koneksi->query("UPDATE user set last_login=now(), token='$token' where User_id='$User_id' ");

    $_SESSION['User_id']=$row['User_id'];
    $_SESSION['Username']=$row['Username'];

    header("location:admin/halaman1.php");  
    
} else {

	 echo"<script>alert('Username atau password salah !');document.location.href='login.php';</script>";

}
?>