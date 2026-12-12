            </div>
        </div>
    </body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>

    .footer-container {
    position: fixed;
    bottom: 0;
    left: 0;
    width: auto;
    background-color: rgba(128, 128, 128, 0.8);
    padding: 5px;
    text-align: left;
}

.copyright-box {
    font-size: 13px;
    color: #ffffff;
}

    </style>
    <title>Pie de Página</title>
</head>
<body>
    <link rel="stylesheet" href="tema.css">
<div class="footer-container">
        <?php
        $año = date("Y");
        $nombre = "AprendeUML";
        $copyright = "&copy; $año $nombre. Con Fines Educativos.";
        ?>
        <p class="copyright-box"><?php echo $copyright; ?></p>
    </div>
</body>
</html>

