<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .x {width:100%; padding:20px; font-size:25px;}
    </style>
</head>
<body>
   
        <?php
            $pi = 3.14;
            $radius = 10;
            $area = $pi * $radius **2;
            echo "<div style='padding:10px; width:200px; font-size:25px; background: red; color:#fff; margin:2px; border-radius:5px;'> Radius is". $radius . "</div>";
            
            echo "<div style='padding:10px; font-size:25px; width:250px; background:aqua; color:#fff; margin:2px; border-radius:5px;'> Area of Circle is: ". $area . "</div>";
          
            
               
        ?>
</body>
</html>