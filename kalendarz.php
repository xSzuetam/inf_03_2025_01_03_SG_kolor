<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalendarz</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>Dni, miesiące, lata... </h1>
    </header>
    <nav>
        <?php
            $server = "localhost";
            $user = "root";
            $password = "";
            $database = "kalendarz";
            $conn = mysqli_connect($server,$user,$password,$database);
            $dd = date("d");
            $mm = date("m");
            $yy = date("y");
            $query = mysqli_query($conn,"SELECT imiona FROM `imieniny` WHERE `data` = '$mm-$dd'");
            $result = mysqli_fetch_array($query);
            $days = [
                1 => "poniedziałek",
                2 => "wtorek",
                3 => "środa",
                4 => "czwartek",
                5 => "piątek",
                6 => "sobota",
                7 => "niedziela"
            ];
            $day = $days[date('N')];
            echo "<p>Dzisiaj jest $day, $dd-$mm-$yy, imieniny: $result[0]</p>";
            mysqli_close($conn);
        ?>
    </nav>
    <section>
        <div id="first">
            <table>
                <tr>
                    <th>Liczba dni</th>
                    <th>miesiąc</th>
                </tr>
                <tr>
                    <td rowspan="7">31</td>
                    <td>styczeń</td>
                </tr>
                <tr>
                    <td>marzec</td>
                </tr>
                <tr>
                    <td>maj</td>
                </tr>
                <tr>
                    <td>lipiec</td>
                </tr>
                <tr>
                    <td>sierpień</td>
                </tr>
                <tr>
                    <td>październik</td>
                </tr>
                <tr>
                    <td>grudzień</td>
                </tr>
                <tr>
                    <td rowspan="4">30</td>
                    <td>kwiecień</td>
                </tr>
                <tr>
                    <td>czerwiec</td>
                </tr>
                <tr>
                    <td>wrzesień</td>
                </tr>
                <tr>
                    <td>listopad</td>
                </tr>
                <tr>
                    <td>28/29</td>
                    <td>luty</td>
                </tr>
            </table>
        </div>
        <div id="second">
            <h2>Sprawdź kto ma urodziny</h2>
            <form method="post" action="kalendarz.php">
                <input type="date" name="data" required min="2024-01-01" max="2024-12-31" value="2024-01-01">
                <input type="submit" name='submit' value="wyślij">
            </form>
            <?php
                 $server = "localhost";
                 $user = "root";
                 $password = "";
                 $database = "kalendarz";
                 $conn = mysqli_connect($server,$user,$password,$database);
                 if(isset($_POST['submit'])){
                    $date = $_POST['data'];
                    $format = date("m-d", strtotime($date));
                    $query = mysqli_query($conn,"SELECT imiona FROM `imieniny` WHERE `data` = '$format'");
                    $result = mysqli_fetch_array($query);
                    echo "Dnia $format są imieniny: $result[0]";
                 }
                 mysqli_close($conn);
            ?>
        </div>
        <div id="third">
            <a href="https://pl.wikipedia.org/wiki/Kalendarz_Majów" target="_blank"><img src="kalendarz.gif" alt="Kalendarz Majów"></a>
            <h2>Rodzaje kalendarzy</h2>
            <ol>
                <li>słoneczny</li>
                <ul>
                    <li>kalendarz Majów</li>
                    <li>juliański</li>
                    <li>gregoriański</li>
                </ul>
                <li>księżycowy</li>
                <ul>
                    <li>starogreci</li>
                    <li>babiloński</li>
                </ul>
            </ol>
        </div>
    </section>
    <footer>
        <p>Stronę opracował(a): 0000000000</p>
    </footer>
</body>
</html>