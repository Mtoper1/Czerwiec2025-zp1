<?php
$polaczenie = mysqli_connect("localhost", "root", "", "medica");
mysqli_set_charset($polaczenie, "utf8");

function wyswietlCechy($polaczenie, $idAbonamentu) {
    $zapytanie = "SELECT Cechy.cecha FROM Abonamenty
                  JOIN SzczegolyAbonamentu ON Abonamenty.id = SzczegolyAbonamentu.Abonamenty_id
                  JOIN Cechy ON SzczegolyAbonamentu.Cechy_id = Cechy.id
                  WHERE Abonamenty.id = " . (int)$idAbonamentu;
    $wynik = mysqli_query($polaczenie, $zapytanie);
    while ($wiersz = mysqli_fetch_row($wynik)) {
        echo "<li>" . $wiersz[0] . "</li>";
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Przychodnia Medica</title>
    <link rel="icon" type="image/png" href="obraz2.png">
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>Abonamenty w przychodni Medica</h1>
    </header>

    <article>
        <?php
        $wynik = mysqli_query($polaczenie, "SELECT nazwa, cena, opis FROM Abonamenty");
        while ($wiersz = mysqli_fetch_row($wynik)) {
            echo "<h3>Pakiet " . $wiersz[0] . " - cena " . $wiersz[1] . " zł</h3>";
            echo "<p>" . $wiersz[2] . "</p>";
        }
        ?>
        <a href="opis.html">Dowiedz się więcej</a>
    </article>

    <main>
        <section>
            <h2>Standardowy</h2>
            <ul>
                <?php wyswietlCechy($polaczenie, 1); ?>
            </ul>
        </section>

        <section>
            <h2>Premium</h2>
            <ul>
                <?php wyswietlCechy($polaczenie, 2); ?>
            </ul>
        </section>

        <section>
            <h2>Dziecko</h2>
            <ul>
                <?php wyswietlCechy($polaczenie, 3); ?>
            </ul>
        </section>
    </main>

    <footer>
        <p><img src="obraz2.png" alt="przychodnia">Stronę przygotował: Wiktor Kargol</p>
    </footer>
</body>
</html>
<?php
mysqli_close($polaczenie);
?>