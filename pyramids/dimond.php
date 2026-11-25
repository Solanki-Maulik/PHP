<?php 

$rows=5;
echo "<pre>";

          

for($i=1; $i<=$rows; $i++){
    for($spaces=$i; $spaces<=$rows; $spaces++){
        echo " ";
    }
    for($stars=1;$stars<=(2 * $i - 1);$stars++){
        echo "*";
    }



    echo "<br>";
}



$rows2=5;
for($i=$rows2; $i>=1; $i--){
    for($spaces=$rows2; $spaces>=$i; $spaces--){
        echo " ";
    }
    for($stars=1;$stars<=(2 * $i - 1);$stars++){
        echo "*";
    }



    echo "<br>";
}
?>