<?php
if (isset($_COOKIE['ciastko'])) {
	$komunikat = "<p>Witaj ponownie na naszej stronie</p>";
} else {
	setcookie('ciastko', 1, time() + 3600);
	$komunikat = "<p>Witaj! Nasza strona używa ciasteczek</p>";
}
?>
<!DOCTYPE html>
<html lang="pl">

<head>
	<meta charset="UTF-8" />
	<title>Podróże dalekie i bliskie</title>
	<link rel="stylesheet" href="styl6.css" />
</head>

<body>
	<header>
		<h1>Biuro podróży: WESOŁA WYPRAWA</h1>
	</header>
	<section id="ciasteczko">
		<?php echo $komunikat; ?>
	</section>
	<main>
		<section id="lewy">
			<table>
				<tr>
					<td><img src="img/polska.jpg" alt="zwiedzanie Krakowa" /></td>
					<td><img src="img/wlochy.jpg" alt="Wenecja i nie tylko" /></td>
				</tr>
				<tr>
					<td><img src="img/grecja.jpg" alt="gorące Greckie wyspy" /></td>
					<td><img src="img/hiszpania.jpg" alt="Słoneczna Barcelona" /></td>
				</tr>
			</table>
		</section>
		<section id="prawy">
			<h3>Proponujemy wycieczki</h3>
			<ul>
				<li>autokarowe
					<ol>
						<li>po Polsce z przewodnikiem</li>
						<li>do Niemiec i Czech</li>
					</ol>
				</li>
				<li>samolotem
					<ol>
						<li>wczasy w Grecji</li>
						<li>zwiedzanie Barcelony</li>
						<li>zwiedzanie Wenecji</li>
					</ol>
				</li>
			</ul>
			<h3>Pobierz dokumenty</h3>
			<p><a href="regulamin.txt">Regulamin korzystania z usług biura podróży</a></p>
			<p><a href="http://galeria.pl/" target="_blank">Tu znajdziesz zdjęcia z naszych wycieczek</a></p>
		</section>
	</main>
	<footer>
		Stronę przygotował: Chr1skyy
	</footer>
</body>

</html>