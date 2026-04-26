<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
        Unesite zeljenu velicinu teksta:
        <br><input type="text" name="velicina" id="velicina"><br>
        <input type="checkbox" name="opcija" id="opcija">Oznaci za potvrudu<hr>
        <button type="post">promjeni</button>
    </form>
    <?php
        $size = $_POST["velicina"];
        $option = $_POST["opcija"];
        if (isset($option)) {
            echo "
                <style>
                    body {
                        font-size: " . $size . "px;
                    }
                </style>
            ";
            echo "checkbox je oznacen";
        } else {
            echo "checkbox nije oznacen";
        }
    ?>
</body>
</html>
