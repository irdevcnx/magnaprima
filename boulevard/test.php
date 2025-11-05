<?php
$str = 'emy & haha';
echo urlencode($str);
echo "<br/>";


$strd = 'emy+%26+haha';
echo urldecode($strd);
echo "<br/>";
?>