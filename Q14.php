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
            <label >Input a Number - </label>
            <input type="text" name="t2">
            
            <input type="submit" value="Submit" name="s1">
        </form>
    </div>
    <div class="x">
        <?php
            if ( isset($_POST['t1']) == true and isset($_POST['t2']) == true)
            {
                $slimit = $_POST['t1'];
                $elimit = $_POST['t2'];
                for ($i = $slimit ; $i<= $elimit; $i++)
                {
                $cnt=0;
                if($i <= 0)
                {
                    $cnt = 1;
                }
                else
                {
                for ( $j=$i ; $j<= $i; $j++)
                {
                    if($i%$j == 0)
                    {
                        $cnt = 0;
                    }
                    else
                    {
                        $cnt = 1;
                    }
                }
                    if ( $cnt = 0)
                    {
                        echo "<div style='padding:10px; font-size:25px; background:#289; color:#fff; display:inline-block; margin:2px; border-radius:5px;'>". $i . " is prime</div> <br>";
                    }
                    else
                    {
                        echo "<div style='padding:10px; font-size:25px; background:#289; color:#fff; display:inline-block; margin:2px; border-radius:5px;'>". $i . " is not prime</div> <br>";
                    }
                }
            }
            }
        ?>
    </div>
</body>
</html>