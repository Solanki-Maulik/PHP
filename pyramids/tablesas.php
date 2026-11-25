<?php 


$rows= 5;
echo "<pre>";
for($i=1;$i<=$rows;$i++){

for($space=$i;$space<$rows;$space++){
    echo " ";
}

for($data=1;$data<=$i;$data++){
    echo $rows * $i;
}
    echo "<br>";
}




?>
