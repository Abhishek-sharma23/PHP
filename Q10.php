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
    <div class="n">
        <form action="" method="post" autocomplet="off">
            <input type="text" name="t1">
        </form>
    </div>
    <br>
    <div class="p">
        <form action="" method="post" autocomplet="off">
            <input type="text" name="t2">
            <input type="submit" value="Submit" name="s1">
        </form>
    </div>
    <div class="n">
        <?php
             if ( isset($_POST['t1']) == "Abhishek"){
                if(isset($_POST['t2']) == "abhiabhi")
                {
                echo "<div style='padding:10px; font-size:25px; background:#259; color:#fff; display:inline-block; margin:2px; border-radius:5px;'>". "User is correct." . "</div>";
             }
            }
            else
             echo "<div style='padding:10px; font-size:25px; background:#259; color:#fff; display:inline-block; margin:2px; border-radius:5px;'>". "User is not correct." . "</div>";
        ?>
    </div>
    
</body>
</html>