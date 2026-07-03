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
    <div class="x">
        <form action="" method="post" autocomplet="off">
            <label >Input a Number - </label>
            <input type="text" name="t1">
            <input type="submit" value="Submit" name="s1">
        </form>
    </div>
    <div class="x">
        <?php
            if ( isset($_POST['t1']) == true){
                $n = $_POST['t1'];
                $c = 0;
                if($n==0)
                {
                    echo "<div style='padding:10px; font-size:25px; background:#456; color:#fff; display:inline-block; margin:2px; border-radius:5px;'>". $n . " is a prime</div>";
                }
                if($n>=2)
                {
                    for($i = 1; $i<=$n/2; $i++)
                    {
                        if($n % $i == 0)
                        {
                            $c = $c + 1;
                        }
                    }
                    if($c!=0){
                    echo "<div style='padding:10px; font-size:25px; background:#456; color:#fff; display:inline-block; margin:2px; border-radius:5px;'>". $n . " is a prime</div>";
                    }
                    else{
                        
                    }
                }


            }

        ?>
    </div>
</body>
</html>

<!-- 
if($n%2!=0 && $n%3!=0 && $n%5!=0)
                {
                    echo "<div style='padding:10px; font-size:25px; background:#456; color:#fff; display:inline-block; margin:2px; border-radius:5px;'>". $n . " is a prime</div>";
                }
                else{
                    echo "<div style='padding:10px; font-size:25px; background:#456; color:#fff; display:inline-block; margin:2px; border-radius:5px;'>". $n . "is not prime</div>";
                }
             -->