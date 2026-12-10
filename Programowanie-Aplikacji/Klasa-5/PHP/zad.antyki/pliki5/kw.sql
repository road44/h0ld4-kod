kw1
SELECT
    idMeble,
    nazwa,
    plik,
    styl,
    cena,
    opis
FROM
    meble
WHERE
    kategoria = 1;

kw2
INSERT INTO
    zakupy
VALUES
    (NULL, 1, 6, 1);

kw3
SELECT
    m.nazwa,
    m.cena
FROM
    meble m
    JOIN zakupy z ON m.idMeble = z.idMeble
WHERE
    z.idKlienci = 1;

kw4
SELECT
    m.nazwa,
    k.imie,
    k.nazwisko
FROM
    meble m
    JOIN zakupy z ON m.idMeble = z.idMeble
    JOIN klienci k ON z.idKlienci = k.idKlienci;