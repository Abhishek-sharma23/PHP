<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    table
    {
        border:solid 1px;
        color:black;
        height:400px;
        width:400px;
        text-align:center;
    }
    td
    {
        width:100px;
        border:solid 1px;
    }
    table tr
    {
        border:solid 2px;
        color:black,
    }
    </style>
<body>
    <div style="margin-left:100px;margin-top:2px;">
        <table>
            <tr>
                <?php
                for($i=1;$i<=6;$i++)
                {
                    echo "<tr>";
                    for($j=1;$j<=5;$j++)
                    {
                        echo "<td>".$i." * ".$j." = ".$i*$j."</td>";
                    }
                    echo "<br></tr>";
                }
                ?>
            </tr>
        </table>
    </div>
</body>
</html>