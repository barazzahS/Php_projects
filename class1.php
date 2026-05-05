<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    class cloth{
        public $color;
        public $material;
        public $size;
        public function __construct($color, $material, $size){
            $this-> color = $color;
            $this-> material = $material;
            $this-> size = $size;
        }
        public function display(){
            return "my ".$this->size. " " .$this-> color. " cloth is made of " . $this->material .".";
        }
    }
        $cloth1 = new cloth("red", "cotton", "large");
        echo $cloth1->display();
        $cloth2 = new cloth("blue", "silk", "medium");
        echo "<br>";
        echo $cloth2->display(); 

    ?>
    <?php
    echo "<p>This work was done by  <b> Barasa</b> on " .date("Y/m/d") . " at " . date("h:i:sa") . "</p>";
    ?>
</body>
</html>