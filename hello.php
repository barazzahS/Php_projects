<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    if ($_SERVER["REQUEST_METHOD"]=="POST"){
        $name=$_POST["name"];
        $email=$_POST["email"];

        echo "<h3>Form results<h3>";
        echo "<p><strong>Name:</strong>" .$name."</p>";
        echo "<p><strong>Email:</strong>".$email."</p>";
    }
    else {
        header("Location: forms.html");
        exit();
    }
    ?>
</body>
</html>