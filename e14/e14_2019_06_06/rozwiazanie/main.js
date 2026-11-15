function przeslij() {
    let imie = document.getElementById("imie").value;
    let nazwisko = document.getElementById("nazwisko").value;
    let email = document.getElementById("email").value.toLowerCase();
    let usluga = document.getElementById("lista").value;
    let tekst = imie + " " + nazwisko + "<br>" + email;
    tekst = tekst + "<br>Usługa: " + usluga;
    document.getElementById("wynik").innerHTML = tekst;
}
