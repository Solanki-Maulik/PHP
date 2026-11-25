<html>
    <body>
        <?php 

        class Car{
            public $name;
            public $brand;
        
        
        function __construct($name,$brand){
            $this->name=$name;
            $this->brand=$brand;

        }

        function get_thing(){
            echo "Car name is: ".$this->name;
            echo "Car brand is: ".$this->brand;
        }
        }
        $volvo = new Car("Volvo","XC90");
        $volvo->get_thing();
        
        ?>
    </body>
</html>