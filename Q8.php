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
            <label >Input I Number - </label>
            <input type="text" name="t1"><br>
            <label >Input II Number - </label>
            <input type="text" name="t2"><br>
            <label >Input III Number - </label>
            <input type="text" name="t3"><br>
            <label >Input IV Number - </label>
            <input type="text" name="t4"><br>
            
            <input type="submit" value="Submit" name="s1">
        </form>
    </div>
    <div class="x">
        <?php
            if ( isset($_POST['t1']) == true or $_POST['t2'] == true or $_POST['t3'] == true or $_POST['t4'] == true){
                $a = $_POST['t1'];
                $b = $_POST['t2'];
                $c = $_POST['t3'];
                $d = $_POST['t4'];
                $m2 = 0;
            //   echo $a ,$b, $c, $d;
                
                if(( $a >= $b and $a <= $c and $a>=$d) or ($a >= $c and $a <= $b and $a<=$d ))
                    {   
                        $m2 = $a;
                    }
                elseif( ($b >= $a && $b <= $c and $b>=$d) or ($b >= $c && $b <= $a and $b<=$d))
                    {   
                        $m2 = $b;
                    }
                elseif (($c >= $b && $c <= $a and $c>=$d) or ($c >= $a && $c <= $b and $c<=$d))
                    {   
                        $m2 = $c;
                    }
                elseif (($d >= $b && $d <= $a and $d>=$c) or ($d >= $a && $d <= $b and $d<=$c))
                    {   
                        $m2 = $d;
                    }
              
            
                echo "<div style='padding:10px; font-size:25px; background:#289; color:#fff; display:inline-block; margin:2px; border-radius:5px;'>". $m2 . "</div>";
            }
        ?>
    </div>
</body>
</html>