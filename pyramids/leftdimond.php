<?php



$peak=5;


//top

for($i=1;$i<=$peak;$i++){

    for($j=1;$j<=$peak - $i;$j++){
        echo "&nbsp;&nbsp;&nbsp;";
    }

    for($k=1;$k<=$i;$k++){
        echo "* ";
    }

    echo "<br>";

}


//bottom
$peak2=4;

for($i=$peak2;$i>=1;$i--){

    for($j=$peak2-$i;$j>=1;$j--){
        echo "&nbsp;&nbsp;&nbsp;";
    }

    for($k=1;$k<=$i;$k++){
        echo "* ";
    }

    echo "<br>";

}




?>