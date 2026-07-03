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
            $i = 101;
            $s = "String";
            $b = TRUE;
            $f = 3.14;
            $c = 'c';

            echo "<div style='padding:10px; width:100px; font-size:25px; background: red; color:#fff; margin:2px; border-radius:5px;'>". $i . "</div>";
            echo "<div style='padding:10px; width:100px; font-size:25px; background:blue; color:#fff; margin:2px; border-radius:5px;'>". $s . "</div>";
            echo "<div style='padding:10px; font-size:25px; width:100px; background:green; color:#fff;  margin:2px; border-radius:5px;'>". $f . "</div>";
            echo "<div style='padding:10px; font-size:25px; width:100px; background:black; color:#fff;  margin:2px; border-radius:5px;'>". $c . "</div>";
            echo "<div style='padding:10px; font-size:25px; width:100px; background:aqua; color:#fff; margin:2px; border-radius:5px;'>". $b . "</div>";
          
            
               
        ?>
</body>
</html>