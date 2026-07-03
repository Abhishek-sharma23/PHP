<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .x 
        {
            width:100%; padding:20px; font-size:25px;
        }
    </style>
</head>
<body>
    <div class="x">
        <form action="" method="post" autocomplet="off">
            <label >Input a Number - </label>
            <input type="text" name="t1">
            <input type="submit" value="Submit" name="s1">
        </form>
    </div>
    <div class="x">
        <?php
            if ( isset($_POST['t1']) == true)
            {
                $limit = $_POST['t1'];
                for ( $n = 1 ; $n <= $limit ; $n++)
                {
                    {
                    for($i = 1,$p=0; $i<=$n/2; $i++)
                    {
                        if($n%$i==0)
                        {
                            $p = $p + $i;
                        }
                    }
                    if ( $p == $n)
                    {
                        echo "<div style='padding:10px; font-size:25px; background:#456; color:#fff; display:inline-block; margin:2px; border-radius:5px;'>". $n . "</div>";
                    }
                }
                
            }
        }
        ?>
    </div>
</body>
</html>