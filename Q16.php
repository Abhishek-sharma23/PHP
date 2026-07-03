<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ques 16</title>
    <style>
        .x1 {
            width: 50%;
            padding: 20px;
            font-size: 25px;
            margin-left: 25%;
            border: solid 1px;
            border-color: black;
        }

        input {
            align-items: flex-start;
        }

        .x {
            margin-left: 25%;
        }
    </style>
</head>

<body>
    <div class="x1">
        <form method="post" autocomplet="off">
            <div>
                <label>Enter Number: </label>
                <input type="text" name="t1">
                <br>
                <input type="submit" value="Submit" name="s1">
            </div>
        </form>
    </div>
    <div class="x">
        <?php
        if (isset($_POST['t1'])) {
            $str = $_POST['t1'];
            $str1 = "";
            $len = strlen($str);;
            $i = 0;
            echo"OUTPUT: &nbsp";
            for ($i = 0; $i < $len; $i++) {
                $str1 = "";
                for ($j = $i; $j < $len; $j++) {
                    $str1 = $str1 . $str[$j];
                    echo "<span style='padding:10px; font-size:25px; color:black; margin:0 2px;'>" . $str1 . "</span>";
                }
            }
        }
        ?>
    </div>
</body>

</html>