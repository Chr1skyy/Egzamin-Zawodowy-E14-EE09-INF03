<!DOCTYPE html>
<html lang="pl">

<head>
	<meta charset="UTF-8" />
	<title>Hurtownia</title>
	<link rel="stylesheet" href="styl1.css" />
</head>

<body>
	<header>
		<section id="logo">
			<img src="komputer.png" alt="hurtownia komputerowa" />
		</section>
		<section id="lista">
			<ul>
				<li>Sprzęt
					<ol>
						<li>Procesory</li>
						<li>Pamięci RAM</li>
						<li>Monitory</li>
						<li>Obudowy</li>
						<li>Karty graficzne</li>
						<li>Dyski twarde</li>
					</ol>
				</li>
				<li>Oprogramowanie</li>
			</ul>
		</section>
		<section id="formularz">
			<h2>Hurtownia komputerowa</h2>
			<form action="sklep.php" method="post">
				<label>
					Wybierz kategorię sprzętu<br />
					<input type="number" name="kategoria" />
				</label>
				<button type="submit">SPRAWDŹ</button>
			</form>
		</section>
	</header>
	<main>
		<h1>Podzespoły we wskazanej kategorii</h1>
		<?php
		$polaczenie = mysqli_connect('localhost', 'root', '', 'sklep');
		if (!empty($_POST['kategoria'])) {
			$kategoria = $_POST['kategoria'];
			$zapytanie = "SELECT nazwa, opis, cena FROM podzespoly WHERE typy_id = $kategoria;";
			$wynik = mysqli_query($polaczenie, $zapytanie);
			while ($wiersz = mysqli_fetch_array($wynik)) {
				echo "<p>{$wiersz['nazwa']} {$wiersz['opis']} CENA: {$wiersz['cena']}</p>";
			}
		} else {
			echo "<p>Wybierz poprawną kategorię sprzętu</p>";
		}
		mysqli_close($polaczenie);
		?>
	</main>
	<footer>
		<h3>Hurtownia działa od poniedziałku do soboty w godzinach 7<sup>00</sup>-16<sup>00</sup></h3>
		<a href="mailto:bok@hurtownia.pl">Napisz do nas</a>
		Partnerzy:
		<a href="http://intel.pl" target="_blank">Intel</a>
		<a href="http://amd.pl" target="_blank">AMD</a>
		<p>Stronę wykonał: Chr1skyy</p>
	</footer>
</body>

</html>