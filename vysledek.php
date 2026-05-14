<?php

$spravneOdpovedi = [
    "praha",
    "12",
    "zelená",
    "7",
    "html",
    "jupiter",
    "81",
    "kočka",
    "mléčná dráha",
    "12"
];

$odpovediUzivatele = $_POST["odpovedi"];

$pocetSpravnych = 0;

foreach($spravneOdpovedi as $index => $spravna) {

    $uzivatelova = strtolower(trim($odpovediUzivatele[$index]));

    if($uzivatelova == $spravna) {
        $pocetSpravnych++;
    }
}

$celkem = count($spravneOdpovedi);

if($pocetSpravnych >= 8) {
    $text = "Jsi génius!";
    $obrazek = "https://1884403144.rsc.cdn77.org/foto/einstein-crop/Njg4eDM4Ny9zbWFydC9pbWc/3649721.jpg?v=0&st=dCRGZSbGTPCk5PxQVdJYGgMnElwGFLzJfdO3LaFNJf8&ts=1600812000&e=0";
}
elseif($pocetSpravnych >= 5) {
    $text = "Jsi skoro použitelný člověk.";
    $obrazek = "https://thumbs.dreamstime.com/b/mr-nerd-office-12402706.jpg";
}
else {
    $text = "Radši si něco zopakuj 😅";
    $obrazek = "https://www.e-teplo.cz/__images/upload/products/max/lumberjack_20.jpg";
}

?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Výsledek</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Výsledek kvízu</h1>

    <p>
        Máš <?= $pocetSpravnych ?> správných odpovědí z <?= $celkem ?>.
    </p>

    <h2><?= $text ?></h2>

    <img src="<?= $obrazek ?>" alt="Výsledek" class="result-image">

    <br><br>

    <a href="index.php" class="btn">Zkusit znovu</a>

</div>

</body>
</html>