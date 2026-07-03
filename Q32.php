<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .x 
        {
            width:100%;padding:20px;font-size:25px;
        }
    </style>
</head>
<body>
    <div class="x">
        <form action="" method="post" autocomplet="off">
            <label >ENTER YOUR BILL UNITS - </label>
            <input type="text" name="t1">
            <input type="submit" value="Submit" name="s1">
        </form>
    </div>
    <div class="x">
        <?php
            if(isset($_POST['t1']) == true)
            {
                $n=$_POST['t1'];
                if($n>=1 and $n<=50)
                {
                    $r=3.50;
                    echo "YOUR ELECTRICITY BILL AMOUNT - ".$r*$n;
                }
                if($n>50 and $n<=150)
                { 
                    $r=4.00;
                    echo "YOUR ELECTRICITY BILL AMOUNT - ".$r*$n;
                }
                 if($n>150 and $n<=250)
                 { 
                    $r=5.20;
                    echo "YOUR ELECTRICITY BILL AMOUNT - ".$r*$n;
                }
                if($n>250)
                {
                    $r=6.50;
                    echo "YOUR ELECTRICITY BILL AMOUNT - ".$r*$n;
                }
            }
        ?>
    </div>
</body>
</html>