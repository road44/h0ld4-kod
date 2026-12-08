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
    <form action="" method="post">
        <label>
            Data odbioru od: </label><input type="date" name="dataOd"> <br>
        <label>do:</label> <input type="date" name="dataDo"><br>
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
            <?php ?>




        </table>
    </main>

    <footer>
        <h3>Egzamin INF.03</h3>
        <p>Autor: 420</p>
    </footer>
</body>

</html>