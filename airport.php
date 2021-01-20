<!DOCTYPE html>
<html lang="pl-PL">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Odloty samolotów</title>
    <link rel="stylesheet" href="styl6.css">
</head>
<body>
    <div class="baner1">
        <h2>Odloty z lotniska</h2>
    </div>

    <div class="baner2">
        <img src="zad6.png" alt="logotyp">
    </div>

    <div class="glowny">
        <h4>tabela odlotów</h4>
        <table>
            <tr>
                <th>lp.</th>
                <th>numer rejsu</th>
                <th>czas</th>
                <th>kierunek</th>
                <th>status</th>
            </tr>
            <?php
                $conn = mysqli_connect("localhost", "root", "", "egzamin");

                $zap = "SELECT id, nr_rejsu, czas, kierunek, status_lotu FROM odloty ORDER BY czas DESC;";
                $que = mysqli_query($conn, $zap);

                while($wynik = mysqli_fetch_assoc($que)) {
                    echo "<tr>";
                        echo "<td>" . $wynik["id"] . "</td>";
                        echo "<td>" . $wynik["nr_rejsu"] . "</td>";
                        echo "<td>" . $wynik["czas"] . "</td>";
                        echo "<td>" . $wynik["kierunek"] . "</td>";
                        echo "<td>" . $wynik["status_lotu"] . "</td>";
                    echo "</tr>";
                }

                mysqli_close($conn)
            ?>
        </table>
    </div>

    <div class="stopka1">
        <a href="kw1.jpg" target="_blank">Pobierz obraz</a>
    </div>

    <div class="stopka2">
        <?php
            if(isset($_COOKIE['ciastko'])) {
                echo "<p><b>Miło nam, że nas znowu odwiedziłeś</b></p>";
            } else {
                setcookie("ciastko", "1", time()+3600*1);
                echo "<p><i> Dzień dobry! Sprawdź regulamin naszej strony </i></p>";
            }
        ?>
    </div>

    <div class="stopka3">
        Autor: 01234567897
    </div>

</body>
</html>