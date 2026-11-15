function przeslij() {
    let regulamin = document.getElementById("regulamin").checked;
    let wynik = document.getElementById("wynik");
    if (regulamin) {
        let imie = document.getElementById("imie").value.toUpperCase();
        let nazwisko = document.getElementById("nazwisko").value.toUpperCase();
        let usluga = document.getElementById("usluga").value;
        let tekst = imie + " " + nazwisko;
        tekst = tekst + "<br>Treść Twojej sprawy: " + usluga;
        tekst = tekst + "<br>Na podany e-mail zostanie wysłana oferta.";
        wynik.innerHTML = tekst;
        wynik.style.color = "black";
    } else {
        wynik.innerHTML = "Musisz zapoznać się z regulaminem";
        wynik.style.color = "red";
    }
}
