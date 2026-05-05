<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    class car{
        public $color;
        public $model;
        public function __construct(string $color, string $model){
            $this->color = $color;
            $this->model = $model;
        }
        public function message(){
            return "My car is a " . $this->color . " " . $this->model . "!";
        }
    }
    $myCar = new car("black", "Volvo");
    echo $myCar->message();
    echo "<br>";
    $myCar2 = new car("red", "Toyota");
    echo $myCar2->message(); 
    ?>
</body>
</html>