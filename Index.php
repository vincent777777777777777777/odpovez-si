<?php
$otazky = [
    "Jaké je hlavní město ČR?",
    "Kolik je 5 + 7?",
    "Jaká barva vznikne smícháním modré a žluté?",
    "Kolik dní má týden?",
    "Jaký jazyk se používá pro tvorbu webů?",
    "Jak se jmenuje největší planeta?",
    "Kolik je 9 × 9?",
    "Jaké zvíře říká ‚mňau‘?",
    "Jak se jmenuje naše galaxie?",
    "Kolik měsíců má rok?"
];
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kvíz</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Kvíz znalostí</h1>

    <form action="vysledek.php" method="post">

        <?php foreach($otazky as $index => $otazka): ?>
            <div class="question">
                <label>
                    <?= ($index + 1) . ". " . $otazka ?>
                </label>

                <input type="text" name="odpovedi[]" required>
            </div>
        <?php endforeach; ?>

        <button type="submit">Odeslat</button>

    </form>
</div>

</body>
</html>