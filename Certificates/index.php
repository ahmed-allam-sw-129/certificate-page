<?php
header('Content-type:image.jpeg');
$font =realpath('arial.ttf');
$image = imagecreatefromjpeg("cer.jpg");
$color = imagecolorallocate($image,51,51,102);
$name = "omar hany";
$teacher = "ahmed hany";
$number = "123-456-789";
imagettftext($image,45,0,120,530, $color,$font,$name);
imagettftext($image,45,0,300,1135, $color,$font,$teacher);
imagettftext($image,45,0,300,1190, $color,$font, $number);
imagejpeg($image,"students/".$name.".jpeg",0);
imagejpeg($image);
imagedestroy($image);
?>

