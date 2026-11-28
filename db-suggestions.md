# Adatbázis struktúra módosítás javaslatok

<!-- ez a fájl egy nem kötelező feladat része -->

- Szombathely kétszer szerepel a cities táblában, eltérő "region" értékkel. Valószínüleg hibás adat? unique szabály
- az "date" oszlopoknál én valószínüleg timestamp-et vagy date-et tárolnék inkább, nem bigint-et
- FK a "city_id" oszlopokra
- én lehet inkább egy "regions" táblát használnék a régiók tárolására, és szintén FK. (nem vagyok enum oszloptípus rajongó)
- vannak -999 max_temp értékek, amik nehezen hihetőek. Valószínüleg hiányzó adatra utalhatnak, vagy legalábbis nem megbízható értékre
- mivel mindhárom időjárás adattábla hordozza a city_id és date oszlopokat, én lehet szimplán csak egy táblával mentem volna, és így megspórolnánk a join-okat.
