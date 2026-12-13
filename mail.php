<?php
//get data from form  
$name = $_POST['name'];
$cname = $_POST['cname'];
$email= $_POST['email'];
$phone = $_POST['phone'];
$message= $_POST['message'];
$to = "phoenixmechanization@gmail.com";
$subject = "Mail From Website";
$txt ="Name = ". $name . "\r\n Company Name = ". $cname . "\r\n Email = " . $email . "\r\n Phone = ". $phone . "\r\n Message =" . $message;
$headers = "From: noreply@yoursite.com";
if($email!=NULL){
    mail($to,$subject,$txt,$headers);
}
//redirect
header("Location:contact-us.php");
?>