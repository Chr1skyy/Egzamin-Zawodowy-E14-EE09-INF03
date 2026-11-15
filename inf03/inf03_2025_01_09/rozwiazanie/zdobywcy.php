<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <title>ZDOBYWCY GÓR</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <header>
        <h1>Klub zdobywców gór polskich</h1>
    </header>
    <nav>
        <a href="kw1.png">kwerenda1</a>
        <a href="kw2.png">kwerenda2</a>
        <a href="kw3.png">kwerenda3</a>
        <a href="kw4.png">kwerenda4</a>
    </nav>
    <main>
        <section id="lewy">
            <img src="logo.png" alt="logo zdobywcy">
            <h3>razem z nami:</h3>
            <ul>
                <li>wyjazdy</li>
                <li>szkolenia</li>
                <li>rekreacja</li>
                <li>wypoczynek</li>
                <li>wyzwania</li>
            </ul>
        </section>
        <section id="prawy">
            <h2>Dołącz do naszego zespołu!</h2>
            <p>Wpisz swoje dane do formularza:</p>
            <form method="POST" action="zdobywcy.php">
                <label for="nazwisko">Nazwisko:</label>
                <input type="text" name="nazwisko" id="nazwisko">
                <label for="imie">Imię:</label>
                <input type="text" name="imie" id="imie">
                <label for="funkcja">Funkcja:</label>
                <select name="funkcja" id="funkcja">
                    <option value="uczestnik">uczestnik</option>
                    <option value="przewodnik">przewodnik</option>
                    <option value="zaopatrzeniowiec">zaopatrzeniowiec</option>
                    <option value="organizator">organizator</option>
                    <option value="ratownik">ratownik</option>
                </select>
                <label>
                    Email:<input type="email" name="email">
                </label>
                <button name="submit">Dodaj</button>
                <?php
                // Skrypt 2
                $polaczenie = mysqli_connect('localhost', 'root', '', 'zdobywcy');
                if (isset($_POST["submit"])) {
                    $nazwisko = $_POST["nazwisko"];
                    $imie = $_POST["imie"];
                    $funkcja = $_POST["funkcja"];
                    $email = $_POST["email"];
                    if (!empty($nazwisko) && !empty($imie) && !empty($funkcja) && !empty($email)) {
                        $zapytanie4 = "INSERT INTO osoby VALUES (NULL, '$nazwisko', '$imie', '$funkcja', '$email');";
                        mysqli_query($polaczenie, $zapytanie4);
                    }
                }
                ?>
                <table>
                    <tr>
                        <th>Nazwisko</th>
                        <th>Imię</th>
                        <th>Funkcja</th>
                        <th>Email</th>
                    </tr>
                    <?php
                    // Skrypt 1
                    $zapytanie2 = "SELECT nazwisko, imie, funkcja, email FROM osoby;";
                    $wynik2 = mysqli_query($polaczenie, $zapytanie2);
                    while ($wiersz = mysqli_fetch_array($wynik2)) {
                        echo "<tr>
                        <td>{$wiersz['nazwisko']}</td>
                        <td>{$wiersz['imie']}</td>
                        <td>{$wiersz['funkcja']}</td>
                        <td>{$wiersz['email']}</td>
                    </tr>";
                    }
                    mysqli_close($polaczenie);
                    ?>
                </table>
            </form>
        </section>
    </main>
    <footer>
        <p>Stronę wykonał: Chr1skyy</p>
    </footer>
</body>

</html>