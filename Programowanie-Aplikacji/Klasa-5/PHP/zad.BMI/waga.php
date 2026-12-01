<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>twój wskaźnik BMI</title>
    <link rel="stylesheet" href="styl4.css">
</head>

<body>
    <header>
        <div id="baner">
            <h2>Oblicz wskaźnik BMI</h2>
        </div>
        <div id="logo">
            <img src="wzor.png" alt="liczymy BMI">
        </div>
    </header>

    <div id="gora">
        <aside>
            <img src="rys1.png" alt="zrzuć kalorie">
        </aside>
        <section>
            <h1>Podaj dane</h1>
            <form action="<?php echo $_server["PHP_SELF"] ?>" method="POST">
                Waga:
                <input type="number" name="waga"> <br>
                Wzrost [cm]: <input type="number" name="wzrost"> <br>
                <input type="submit" value="Licz BMI i zapisz wynik" name="guzik">
            </form>
            <?php

            $link = mysqli_connect('127.0.0.1', 'root', '', 'bmi');


            if (isset($_POST['guzik'])) {
                $waga = $_POST['waga'];
                $wzrost = $_POST['wzrost'];
                if (!empty($wzrost) || (!empty($waga))) {
                    $bmi = ($waga / ($wzrost * $wzrost)) * 10000;
                    echo "Twoja waga: $waga; Twój Wzrost: $wzrost. <br> BMI wynosi: $bmi.";
                }
            }

            if ($bmi <= 18) {
                $przedzial = 1;
            } else if ($bmi > 18 && $bmi <= 25) {
                $przedzial = 2;
            } else if ($bmi > 25 && $bmi <= 30) {
                $przedzial = 3;
            } else if ($bmi > 30 && $bmi <= 100) {
                $przedzial = 4;
            } else {
                echo "<br>Źle";
            }

            $data = date('Y-m-d');
            echo "<br>$data";



            ?>
        </section>
    </div>
    <main>
        <!-- skrypt -->
    </main>
    <footer>autor: 88855544477
        <a href="#">Wynik działania kwerendy 2</a>
    </footer>
</body>

</html>