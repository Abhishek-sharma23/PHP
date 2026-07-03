<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="fontawesome\css\all.css">
    <style>
        td 
        { 
            width:800px;height:80px;text-align:center;
            border:solid 1px;
        }
    </style>
</head>
<body style="margin-left:50px">
    <div class="container">
        <table>
            <th>ROLLNO</th>
            <th>NAME</th>
            <th>AGE</th>
            <th>CLASS</th>
            <th>CITY</th>
            <th>PHONE</th>
            <th>DOB</th>
<?php
$arr=array(array(101,"RITESH BAGDI",21,"BCA","Ajmer",7597372851,"21/11/2003"),
array(102,"ABHISHEK SHARMA",25,"BCA","Jaipur",8890156922,"23/12/2001"),
array(103,"RAUNAK GUPTA",20,"BCA","Ajmer",7597372851,"15/06/2004"),
array(104,"ROHIT KHATRI",21,"BCA","Ajmer",7597372851,"21/11/2003"),
array(105,"JATIN SHAKYAWAR",21,"BCA","Ajmer",7597372851,"21/11/2003"),
array(106,"GAURAV CHAUHAN",21,"BCA","Ajmer",7597372851,"21/11/2003"),
array(107,"VAIBHAV JAIN",21,"BCA","Ajmer",7597372851,"21/11/2003"),
array(108,"JATIN SINGODIYA",21,"BCA","Ajmer",7597372851,"21/11/2003"),
array(109,"RITIKA NIMESH",20,"BCA","Ajmer",7597372851,"23/11/2003"),
array(110,"NISHITA",21,"BCA","Ajmer",7597372851,"14/11/2004"),
array(111,"Taniya Doliya",26,"BCA","Ajmer",7597372851,"28/11/1998"),
array(112,"Hansika Shivnani",26,"BCA","Ajmer",7597372851,"23/11/1998"));
for($i=0;$i<12;$i++)
{
    echo "<tr>";
    for($j=0;$j<7;$j++)
    {
        echo "<td class='bw'>".$arr[$i][$j]."</td>";
    }
    echo "<br>";
    echo "</tr>";
}
?>
        </table>
    </div>
</body>
</html>