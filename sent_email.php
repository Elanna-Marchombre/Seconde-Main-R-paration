<?php
$to = "secondmain.reparation@gmail.com";
$subject = "Inscription";
$txt = "Hello world!";
$headers = "From: webmaster@example.com" . "\r\n" .

mail($to,$subject,$txt,$headers);
?> 