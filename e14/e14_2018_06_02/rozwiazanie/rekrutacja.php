<?php
$polaczenie = mysqli_connect('localhost', 'root', '', 'baza');
$imie = $_POST['imie'];
$nazwisko = $_POST['nazwisko'];
$stanowisko = $_POST['stanowisko'];
$zapytanie = "INSERT INTO pracownicy VALUES (NULL, '$imie', '$nazwisko', $stanowisko);";
mysqli_query($polaczenie, $zapytanie);
echo "Dodano dane rekrutacyjne do bazy";
mysqli_close($polaczenie);
?>
