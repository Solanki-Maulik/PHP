<?php 

$rows=5;
echo "<pre>";

          

for($i=1; $i<=$rows; $i++){
    for($spaces=1; $spaces<=$i; $spaces++){
        echo "*";
    }
   



    echo "<br>";
}



$rows2=4;
for($i=$rows2; $i>=1; $i--){
    for($spaces=$i; $spaces>=1; $spaces--){
        echo "*";
    }



    echo "<br>";
}
 ?>