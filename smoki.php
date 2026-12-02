<?php
$polaczenie = mysqli_connect("localhost", "root", "", "smoki");

$zapytanieKraje = "SELECT DISTINCT pochodzenie FROM smok ORDER BY pochodzenie ASC";
$wynikKraje = mysqli_query($polaczenie, $zapytanieKraje);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Smoki</title>
    <link rel="stylesheet" href="styl.css">
    <script>
        function pokaz(numer) {
            for (let i = 1; i <= 3; i++) {
                document.getElementById("sekcja" + i).style.display = "none";
                document.getElementById("blok" + i).style.backgroundColor = "#FFAEA5";
            }
            document.getElementById("sekcja" + numer).style.display = "block";
            document.getElementById("blok" + numer).style.backgroundColor = "MistyRose";
        }
    </script>
</head>
<body>
    <header>
        <h2>Poznaj smoki!</h2>
    </header>

    <nav>
        <section id="blok1" onclick="pokaz(1)">Baza</section>
        <section id="blok2" onclick="pokaz(2)">Opisy</section>
        <section id="blok3" onclick="pokaz(3)">Galeria</section>
    </nav>

    <main>
        <section id="sekcja1">
            <h3>Baza Smoków</h3>
            <form method="post" action="smoki.php">
                <select name="kraj">
                    <?php
                    while ($kraj = mysqli_fetch_row($wynikKraje)) {
                        echo "<option>$kraj[0]</option>";
                    }
                    ?>
                </select>
                <input type="submit" value="Szukaj">
            </form>
            <table>
                <tr>
                    <th>Nazwa</th>
                    <th>Długość</th>
                    <th>Szerokość</th>
                </tr>
                <?php
                if (isset($_POST["kraj"])) {
                    $wybranyKraj = $_POST["kraj"];
                    $zapytanieSmoki = "SELECT nazwa, dlugosc, szerokosc FROM smok WHERE pochodzenie = '$wybranyKraj'";
                    $wynikSmoki = mysqli_query($polaczenie, $zapytanieSmoki);

                    while ($smok = mysqli_fetch_row($wynikSmoki)) {
                        echo "<tr><td>$smok[0]</td><td>$smok[1]</td><td>$smok[2]</td></tr>";
                    }
                }
                ?>
            </table>
        </section>

        <section id="sekcja2">
            <h3>Opisy smoków</h3>
            <dl>
                <dt>Smok czerwony</dt>
                <dd>Pochodzi z Chin. Ma 1000 lat. Żywi się mniejszymi zwierzętami. Posiada łuski cenne na rynkach wschodnich do wyrabiania lekarstw. Jest dziki i groźny.</dd>

                <dt>Smok zielony</dt>
                <dd>Pochodzi z Bułgarii. Ma 10000 lat. Żywi się mniejszymi zwierzętami, ale tylko w kolorze zielonym. Jest kosmaty. Z sierści zgubionej przez niego, tka się najdroższe materiały.</dd>

                <dt>Smok niebieski</dt>
                <dd>Pochodzi z Francji. Ma 100 lat. Żywi się owocami morza. Jest natchnieniem dla najlepszych malarzy. Często im pozuje. Smok ten jest przyjacielem ludzi i czasami im pomaga. Jest jednak próżny i nie lubi się przepracowywać.</dd>
            </dl>
        </section>

        <section id="sekcja3">
            <h3>Galeria</h3>
            <img src="smok1.jpg" alt="Smok czerwony">
            <img src="smok2.jpg" alt="Smok wielki">
            <img src="smok3.jpg" alt="Skrzydlaty łaciaty">
        </section>
    </main>

    <footer>
        <p>Stronę opracował: 28</p>
    </footer>

    <?php
    mysqli_close($polaczenie);
    ?>
</body>
</html>