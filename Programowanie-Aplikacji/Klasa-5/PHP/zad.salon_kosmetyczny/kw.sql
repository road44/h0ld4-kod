kw1.
SELECT
    nazwa,
    cena
FROM
    uslugi
WHERE
    cena >= 50;

kw2.
SELECT
    avg(cena),
    count(nazwa)
FROM
    uslugi
WHERE
    rodzaj = 1;

kw3 CREATE USER 'kosmetyczka2' @'host' IDENTIFIED BY 'Kosmet34';

kw4 GRANT
SELECT
,
UPDATE
    ON salon.uslugi TO "kosmetyczka" @"localhost";