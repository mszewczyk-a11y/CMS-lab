# Koło Działa – projekt MP1

## Firma

Koło Działa to fikcyjny serwis rowerowy. Robimy przeglądy, regulujemy hamulce i wymieniamy dętki. Naszymi klientami są głównie osoby, które jeżdżą rowerem do pracy albo na uczelnię, oraz rodziny przygotowujące rowery do sezonu.

## Dla kogo jest strona?

**Ola, 22 lata, studentka.** Jeździ rowerem na zajęcia. Od kilku dni piszczy jej przedni hamulec. Chce umówić naprawę, ale między zajęciami trudno jej zadzwonić. Wchodzi na stronę z telefonu. Powinna łatwo znaleźć przycisk „Zapytaj o termin” i wysłać wiadomość.

**Marek, 39 lat, rodzic.** Przed rodzinnym wyjazdem chce oddać trzy rowery na przegląd. Na laptopie sprawdza ofertę i próbuje oszacować łączny koszt. Powinien móc kliknąć „Sprawdź cennik” i zobaczyć, ile kosztuje przegląd jednego roweru oraz co obejmuje.

## Mapa strony

```text
Strona główna
├── O nas
├── Oferta
├── Cennik
├── Jak przygotować rower do serwisu
├── Aktualności
├── Kontakt
└── Polityka prywatności
```

## Dlaczego WordPress?

Według danych W3Techs przytoczonych w karcie zajęć z października 2026 r. WordPress miał 58,7% udziału wśród stron z rozpoznanym CMS.
W naszym serwisie ważne jest to, że pracownik może sam zmienić cenę przeglądu, a klient może zapytać o termin przez formularz Contact Form 7.
Rozważałem też Shopify, ale firma przyjmuje rowery do naprawy na miejscu i nie potrzebuje koszyka ani płatności online.

## Użycie AI
L1
Korzystałem z ChatGPT przy konfiguracji WordPressa, rozwiązaniu problemu z adresem logowania i przygotowaniu szkicu opisu firmy oraz person. ChatGPT pomógł mi w sworzeniu blueprintu. 
L2
AI generowało zdjęcia oraz niektóre teksty na stronie oraz Pomogło w przygotowaniu pliku PHP.

L3
AI wykorzystałem do:
-dostosowania wyglądu strony i napisania kodu CSS,
-dobrania kolorów i sprawdzenia kontrastu,
-przeprowadzenia testów dostępności Lighthouse, WAVE, axe i NVDA,
