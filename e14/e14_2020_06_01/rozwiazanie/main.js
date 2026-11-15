function oblicz() {
    let powierzchnia = Number(document.getElementById("powierzchnia").value);
    let liczbaPuszek = Math.ceil(powierzchnia / 4);
    document.getElementById("wynik").innerHTML = "Liczba jednolitrowych puszek farby potrzebnych do pomalowania wynosi: " + liczbaPuszek;
}
