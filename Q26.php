<?php
$arr = array(array(1,2,3,4),array(5,6,7,8),array(9,10,11,12),array(13,14,15,16));
echo "TRANSPOSE MATRIX <BR>";
for($i = 0; $i<4; $i++)
{
    for($j = 0; $j<4; $j++)
    {
        echo $arr[$i][$j]."&nbsp &nbsp";
    }
    echo "<br>";
}
echo "<BR><BR> DIAGONAL MATRIX <BR>";
for($i = 0; $i<4; $i++)
{
    for($j = 0; $j<4; $j++)
    {   
        if($i == 0 && $j==0 || $i == 1 && $j==1 || $i == 2  && $j==2 || $i == 3 && $j==3 || $i == 4 && $j==4)
        {
            echo $arr[$i][$j]."&nbsp &nbsp";
        }
        else
        {
            echo "&nbsp &nbsp &nbsp";
        }
    }
    echo "<br>";
}
echo "<BR><BR> SUM OF ALL ROWS OF MATRIX <BR>";
$sum = 0;
for($i = 0; $i<4; $i++)
{   $sum = 0;
    for($j = 0; $j<4; $j++)
    {   
        $sum+= $arr[$i][$j];
        echo $arr[$i][$j]."&nbsp &nbsp ";
    }
    echo " -- ".$sum;
    echo "<br>";
}
echo "<BR><BR> MAX ELEMENT FROM ROWS OF MATRIX <BR>";
$sum = 0;
for($i = 0; $i<4; $i++)
{   
    $max = 0;
    for($j = 0; $j<4; $j++)
    {   
        if($max<=$arr[$i][$j])
        {
            $max = $arr[$i][$j];
        }
        echo $arr[$i][$j]."&nbsp &nbsp ";
    }
    echo " &nbsp  max --".$max;
    echo "<br>";
}
?>