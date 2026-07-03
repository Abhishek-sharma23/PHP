<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="fontawesome/css/all.css">
    <style>
        table tr td { width:80px; height:80px; text-align: center;}
        .bb { background-color: #000;}
        .bw { background-color: #fff;}
        .tc1 { color:#ff0;}
        .tc2 { color:#f0f;}
    </style>
</head>
<body>
    <div class="container">
        <table>
        <?php
            $x = 1;
            for($i = 1 ; $i <= 8 ; $i++){
                $x = ($i % 2 == 0)?0:1;
                echo "<tr>";
                for ( $j = 1 ; $j <= 8 ; $j++){
                    if ( $x == 0){
                        if ( $i == 2){
                            echo "<td class='bb'><span class='fa-solid fa-chess-pawn tc1 fa-2xl'></span></td>";
                        }
                        else if ( $i == 7){
                            echo "<td class='bb'><span class='fa-solid fa-chess-pawn tc2 fa-2xl'></span></td>";
                        }
                        else if ( $i == 1 && $j == 8){
                            echo "<td class='bb'><span class='fa-solid fa-chess-rook tc1 fa-2xl'></span></td>";
                        }
                        else if ( $i == 1 && $j == 2){
                            echo "<td class='bb'><span class='fa-solid fa-chess-knight tc1 fa-2xl'></span></td>";
                        }
                        else if ( $i == 1 && $j == 6){
                            echo "<td class='bb'><span class='fa-solid fa-chess-bishop tc1 fa-2xl'></span></td>";
                        }
                        else if ( $i == 1 && $j == 4){
                            echo "<td class='bb'><span class='fa-solid fa-chess-king tc1 fa-2xl'></span></td>";
                        }

                        else if ( $i == 8 && $j == 1){
                            echo "<td class='bb'><span class='fa-solid fa-chess-rook tc2 fa-2xl'></span></td>";
                        }
                        else if ( $i == 8 && $j == 7){
                            echo "<td class='bb'><span class='fa-solid fa-chess-knight tc2 fa-2xl'></span></td>";
                        }
                        else if ( $i == 8 && $j == 3){
                            echo "<td class='bb'><span class='fa-solid fa-chess-bishop tc2 fa-2xl'></span></td>";
                        }
                        else if ( $i == 8 && $j == 5){
                            echo "<td class='bb'><span class='fa-solid fa-chess-king tc2 fa-2xl'></span></td>";
                        }

                        else{
                            echo "<td class='bb'>1</td>";
                        }
                    }
                    else{
                        if ( $i == 2){
                            echo "<td class='bw'><span class='fa-solid fa-chess-pawn tc1 fa-2xl'></span></td>";
                        }
                        else if ( $i == 7){
                            echo "<td class='bw'><span class='fa-solid fa-chess-pawn tc2 fa-2xl'></span></td>";
                        }
                        else if ( $i == 1 && $j == 1){
                            echo "<td class='bw'><span class='fa-solid fa-chess-rook tc1 fa-2xl'></span></td>";
                        }
                        else if ( $i == 1 && $j == 7){
                            echo "<td class='bw'><span class='fa-solid fa-chess-knight tc1 fa-2xl'></span></td>";
                        }
                        else if ( $i == 1 && $j == 3){
                            echo "<td class='bw'><span class='fa-solid fa-chess-bishop tc1 fa-2xl'></span></td>";
                        }
                        else if ( $i == 1 && $j == 5){
                            echo "<td class='bw'><span class='fa-solid fa-chess-queen tc1 fa-2xl'></span></td>";
                        }

                        else if ( $i == 8 && $j == 8){
                            echo "<td class='bw'><span class='fa-solid fa-chess-rook tc2 fa-2xl'></span></td>";
                        }
                        else if ( $i == 8 && $j == 2){
                            echo "<td class='bw'><span class='fa-solid fa-chess-knight tc2 fa-2xl'></span></td>";
                        }
                        else if ( $i == 8 && $j == 6){
                            echo "<td class='bw'><span class='fa-solid fa-chess-bishop tc2 fa-2xl'></span></td>";
                        }
                        else if ( $i == 8 && $j == 4){
                            echo "<td class='bw'><span class='fa-solid fa-chess-queen tc2 fa-2xl'></span></td>";
                        }

                        else{
                            echo "<td class='bw'>&nbsp</td>";
                        }
                    }
                    $x = ($x == 0)? 1 : 0;
                }
                echo "</tr>";
            }
        ?>
        </table>
    </div>
    <div class="container-fluid">
            
        <div class="row p-2">
        </div>
       <div class="row">
        <div class="col-sm-4 p-2">
            <form name="form1" method="post" autocomplete="off">
                <div class="p-2">
                    <input type="text" class="form-control" name="t1" id="" placeholder="Username" required>
                </div>
                <div class="p-2">
                    <input type="password" class="form-control" name="t2" id="" placeholder="Password" required>
                </div>
                <div class="p-2">
                    <input type="submit" value="Submit" name="btn1" class="btn btn-primary form-control" >
                </div>
            </form>
        </div>
        <div class="col-sm-8 p-2">
            <?php
                if ( isset($_POST['btn1']) == true){
                    $un = $_POST['t1'];
                    $pw = $_POST['t2'];
                }

                
            ?>
        </div>
       </div> 
    </div>
</body>
</html>