function kolorTla(kolor) {
    document.getElementById("prawy").style.backgroundColor = kolor;
}

function zmienKolorCzcionki() {
    let kolor = document.getElementById("kolorCzcionki").value;
    document.getElementById("prawy").style.color = kolor;
}

function zmienRozmiar() {
    let rozmiar = document.getElementById("rozmiar").value;
    document.getElementById("prawy").style.fontSize = rozmiar;
}

function zmienRamke() {
    let obraz = document.getElementById("obraz");
    if (document.getElementById("ramka").checked) {
        obraz.style.border = "1px solid white";
    } else {
        obraz.style.border = "none";
    }
}

function zmienPunktor(typ) {
    document.getElementById("lista").style.listStyleType = typ;
}
