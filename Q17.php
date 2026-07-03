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
        input{
            align-items: flex-start;
        }
        .x{  margin-left:25%;

        }
        /* label{
            width:1000px;
        } */
    </style>
</head>
<body>
    <div class="x1">
        <form action="" method="post" autocomplet="off">
            <div>
            <label >First Name: </label>
            <input type="text" name="t1">
            <br>
            <label >Last Name: </label>
            <input type="text" name="t2">
            <br>
            <label >Class: </label>
            <input type="text" name="t3">
            <br>
            <label >City: </label>
            <input type="text" name="t4">
            <br>
            <label >Phone No.: </label>
            <input type="text" name="t5">
            <br>
            <label >Email: </label>
            <input type="text" name="t6">
            <br>
            <input type="submit" value="Submit" name="s1">
            </div>
        </form>
    </div>
    <div class="x">
        <?php
            if ( isset($_POST['t1']) == true and isset($_POST['t2']) == true and isset($_POST['t3']) == true and isset($_POST['t4']) == true and isset($_POST['t5']) == true and isset($_POST['t6']) == true)
            {
                $fn = $_POST['t1'];
                $ln = $_POST['t2'];
                $cl = $_POST['t3'];
                $ct = $_POST['t4'];
                $pn = $_POST['t5'];
                $em = $_POST['t6'];
        echo "<div style='padding:10px; font-size:25px; background:#910; color:#fff; display:inline-block; margin:2px; border-radius:5px;'> FIRST NAME: &nbsp". $fn . "</div> <br>";
         echo "<div style='padding:10px; font-size:25px; background:#789; color:#fff; display:inline-block; margin:2px; border-radius:5px;'>LAST NAME: &nbsp". $ln . "</div> <br>";
          echo "<div style='padding:10px; font-size:25px; background:#987; color:#fff; display:inline-block; margin:2px; border-radius:5px;'>CLASS: &nbsp". $cl . "</div> <br>";
           echo "<div style='padding:10px; font-size:25px; background:#253; color:#fff; display:inline-block; margin:2px; border-radius:5px;'>CITY: &nbsp". $ct . "</div> <br>";
            echo "<div style='padding:10px; font-size:25px; background:#189; color:#fff; display:inline-block; margin:2px; border-radius:5px;'>PHONENO. &nbsp". $pn . "</div> <br>";
            echo "<div style='padding:10px; font-size:25px; background:#456; color:#fff; display:inline-block; margin:2px; border-radius:5px;'>EMAIL: &nbsp". $em . "</div>";
            }
        ?>
    </div>
</body>
</html>