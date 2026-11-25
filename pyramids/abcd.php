<?php 

$rows=6;
echo "<pre>";

          

for($i=1; $i<=$rows; $i++){
    for($spaces=$i; $spaces<$rows; $spaces++){
        echo "  ";
    }
    for($for=1;$for<=($i - 1);$for++){
        echo chr(64+ $for) . " ";
    }

    for($rev=$i - 1;$rev>=0;$rev--){
        echo chr(65 + $rev)  . " ";
    }



    echo "<br>";
}
 