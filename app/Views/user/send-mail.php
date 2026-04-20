<?php

$to = "sudipta.biswas.5648@gmail.com";
$subject = "New Strategy Call Booking";

$message = "
Full Name: " . $_POST['full_name'] . "
Designation: " . $_POST['designation'] . "
Phone (with country code): " . $_POST['full_phone'] . "
Email: " . $_POST['email'] . "
Business Name: " . $_POST['business_name'] . "
Business Type: " . $_POST['business_type'] . "
State: " . $_POST['state'] . "
City: " . $_POST['city'] . "
";

$headers = "From: noreply@yourdomain.com\r\n";
$headers .= "Reply-To: " . $_POST['email'] . "\r\n";

if (mail($to, $subject, $message, $headers)) {
  echo "success";
} else {
  echo "error";
}
