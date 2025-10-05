<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>tugas server side</title>
    <link rel="icon" type="image/png" href="foto/Ardyan Hardana N (1).jpg">
</head>
<body>
    <div class="profil">
    <img src="foto/Ardyan Hardana N (1).jpg" alt="img">
    <table>
        <tr>
            <th>Nama</th>
            <th>NIM</th>
            <th>Fakultas</th>
            <th>Program studi</th>
        </tr>
        <tr>
            <td>Ardyan Hardana Nugraha</td>
            <td>10202243003</td>
            <td>Rekayasa Industri</td>
            <td>Sistem Informasi</td>
        </tr>
    </table>
    </div>
    </table>
   <?php
$links = [
    ["https://github.com/ardyanhn10", "foto/github-sign.png", "Github"],
    ["https://www.instagram.com/ardyanhn_/", "foto/Instagram_icon.png.webp", "Instagram"],
    ["mailto:email@septiandjorgi.com", "foto/linkedin-icon.svg", "Email"]
];
?>

<div class="link">
    <?php
    foreach ($links as $link) {
        echo '<a href="' . $link[0] . '" target="_blank"><img src="' . $link[1] . '" alt="' . $link[2] . '"></a>';
    }
    ?>
</div>

    <div class="waktu">
        <time datetime="9/29/2025">01 Oktober 2025</time>
    </div>
    <div class="copyright">
        <h6>&copy; Ardyan Hardana Nugraha | All Rights Reserved</h6>
    </div>
    
</body>
</html>