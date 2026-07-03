<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="fontawesome\css\all.css">
    <title>FORM</title>
</head>
<style>
    #f
    {
        margin-left:35%;
        margin-top:150px;
        border-color:black;
        border:1px solid;
        width:270px;
        height:250px;
        border:1px solid;
        border-radius:5px;
    }
    label
    {
        margin-top:50;
        margin-left:20px;
    }
    input
    {
        align:left;
         margin-left:20px;    
    }
    .bt
    {
        background-color: deepskyblue;
        border:1px solid;
        border-radius:2px;
        margin-left:35%;
        margin-top:20px;
    }
    .l1
    {
        margin-left:25%;
        font-size:20px;
    }
    </style>
<body>
    <div class = "r">
       <form id = "f" action="" method="post" autocomplet="off">
           <label class = "l1" >SIGNUP FORM</label><br>
            <div style="margin-top:20px;">
            <label > NAME</label><br>
            <input type="text" name="t1"><BR>
            <label >EMAIL</label><BR>
            <input type="text" name="t2"><BR>
            <label >PASSWARD</label><BR>
            <input type="text" name="t3"><BR>
            <label >MOBILE NUMBER</label><BR>
            <input type="text" name="t4"><BR>
            <button class="bt">SIGNUP</button>
        </div>
        </form>
</div>
</body>
</html>