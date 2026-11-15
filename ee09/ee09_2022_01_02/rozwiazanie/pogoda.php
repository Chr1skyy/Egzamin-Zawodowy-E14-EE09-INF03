<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8" />
	<title>Prognoza pogody Wrocław</title>
	<link rel="stylesheet" href="styl2.css" />
</head>
<body>
	<header>
		<section id="baner1">
			<img src="logo.png" alt="meteo" />
		</section>
		<section id="baner2">
			<h1>Prognoza dla Wrocławia</h1>
		</section>
		<section id="baner3">
			<p>maj, 2019 r.</p>
		</section>
	</header>
	<main>
		<table>
			<tr>
				<th>DATA</th>
				<th>TEMPERATURA W NOCY</th>
				<th>TEMPERATURA W DZIEŃ</th>
				<th>OPADY [mm/h]</th>
				<th>CIŚNIENIE [hPa]</th>
			</tr>
			<?php
			$polaczenie = mysqli_connect('localhost', 'root', '', 'prognoza');
			$zapytanie = "SELECT * FROM pogoda WHERE miasta_id = 1 ORDER BY data_prognozy ASC;";
			$wynik = mysqli_query($polaczenie, $zapytanie);
			while ($wiersz = mysqli_fetch_array($wynik)) {
				echo "<tr><td>{$wiersz['data_prognozy']}</td><td>{$wiersz['temperatura_noc']}</td><td>{$wiersz['temperatura_dzien']}</td><td>{$wiersz['opady']}</td><td>{$wiersz['cisnienie']}</td></tr>";
			}
			mysqli_close($polaczenie);
			?>
		</table>
	</main>
	<section id="lewy">
		<img src="obraz.jpg" alt="Polska, Wrocław" />
	</section>
	<section id="prawy">
		<a href="kwerendy.txt">Pobierz kwerendy</a>
	</section>
	<footer>
		<p>Stronę wykonał: Chr1skyy</p>
	</footer>
</body>
</html>