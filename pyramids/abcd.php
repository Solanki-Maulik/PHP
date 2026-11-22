<?php 

$rows=5;
echo "<pre>";

          

for($i=1; $i<=$rows; $i++){
    for($spaces=$i; $spaces<$rows; $spaces++){
        echo " ";
    }
    for($stars=1;$stars<=(2 * $i - 1);$stars++){
        echo chr(64 + $stars);
    }



    echo "<br>";
}
