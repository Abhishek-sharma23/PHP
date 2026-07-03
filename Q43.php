<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .x1 
        {
            width:50%; padding:20px; font-size:25px;
            margin-left:25%;
            border:solid 1px;
            border-color:black;
        }
        input
        {
            align-items: flex-start;
        }
        .x
        {  
            margin-left:25%;
        }
    </style>
</head>
<body>
    <div class="x1">
        <form action="" method="post" autocomplet="off">       
            <label>INPUT STRING-- </label>
            <input type="text" name="t1">
            <br>
            <input type="submit" value="Submit" name="s1">
        </form>
    </div>
    <div class="x">
        <?php
            if ( isset($_POST['t1']) == true)
            {
                $str = $_POST['t1'];
                $str1 = "";
                for($i=0;$i<strlen($str);$i++)
                {
                    for($j = $i; $j<=strlen($str); $j++)
                    {
                       
                    }                
                }
                echo sort($str);
            }
        ?>
    </div>
</body>
</html>