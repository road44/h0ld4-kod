<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mieszalnia farb</title>
    <link rel="shortcut icon" href="fav.png" type="image/x-icon">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <nav><img src="baner.jpg" alt=""></nav>
    <form action="index.php" method="post">
        <label>
            Data odbioru od: </label><input type="date" name="dataOd">
        <label>do:</label> <input type="date" name="dataDo">
        <input type="submit" value="Wyszukaj">
    </form>
    <main>
        <table>
            <tr>
                <th>Nr. zamowienia</th>
                <th>Nazwisko</th>
                <th>Imie</th>
                <th>Kolor</th>
                <th>Pojemność [ml]</th>
                <th>Data odbioru</th>
            </tr>
            <?php
            $link = mysqli_connect('127.0.0.1', 'root', '', 'mieszalnia');
            $dataOd = $_POST['dataOd'];
            $dataDo = $_POST['dataDo'];

            $pyt2 = "SELECT nazwisko, imie, z.id, z.kod_koloru, z.pojemnosc, z.data_odbioru FROM klienci join zamowienia z on klienci.id = z.id_klienta order by z.data_odbioru ASC;";

            $pyt3 = "SELECT nazwisko, imie, z.id, z.kod_koloru, z.pojemnosc, z.data_odbioru FROM klienci join zamowienia z on klienci.id = z.id_klienta where z.data_odbioru between '2021-11-05' and '2021-11-07' order by z.data_odbioru ASC;";
            if (empty($dataOd) && empty($dataDo)) {
                $odp2 = mysqli_query($link, $pyt2);
                while ($row = mysqli_fetch_row($odp2)) {
                    echo "<tr>
                    <td>$row[0]</td>
                    <td>$row[1]</td>
                    <td>$row[2]</td>
                    <td style='background: #$row[3]'>$row[3]</td>
                    <td>$row[4]</td>
                    <td>$row[5]</td>
                    </tr>";
                }
            } else {
                $odp3 = mysqli_query($link, $pyt3);
                while ($row = mysqli_fetch_row($odp3)) {
                    echo "<tr>
                    <td>$row[0]</td>
                    <td>$row[1]</td>
                    <td>$row[2]</td>
                    <td style='background: #$row[3]'>$row[3]</td>
                    <td>$row[4]</td>
                    <td>$row[5]</td>
                    </tr>";
                }
            }
            mysqli_close($link);


            ?>




        </table>
    </main>

    <footer>
        <h3>Egzamin INF.03</h3>
        <p>Autor: 420</p>
    </footer>
</body>

</html>