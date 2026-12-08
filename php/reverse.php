<?php
$num=1234;
$reverse=0;
while($num >0)
{
$rem=$num %10;
$reverse=($reverse *10) +$rem;
$num=(int)($sum /10);
}
echo "reverse number=" .$reverse;
?>
