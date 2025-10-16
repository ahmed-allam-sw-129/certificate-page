<?php
if(isset($_POST["generate"])){
$font =realpath('arial.ttf');
$image = imagecreatefromjpeg("cer.jpg");
$color = imagecolorallocate($image,51,51,102);


imagettftext($image,45,0,120,530, $color,$font,$_POST["studentname"]);
imagettftext($image,45,0,300,1135, $color,$font,$_POST["teachername"]);
imagettftext($image,45,0,300,1190, $color,$font, $_POST["number"]);
imagejpeg($image,"students/".$_POST["studentname"].".jpeg",0);

imagedestroy($image);}
echo "<center>insert successfully</center>" ;
?>

