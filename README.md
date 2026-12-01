# VAII cvičenie 09

Momentálne je otvorená vetva __MASTER__, ktorá obsahuje _štartér_. Riešenie obsahuje vetva __SOLUTION__.

## Zadanie

Východiskom zadania je aplikácia z cvičenia 08. Doplňte prihlasovanie používateľov a  autorizáciu pre pridávanie a úpravu príspevkov. 
Používateľ, ktorý nie je prihlásený, môže len prezerať príspevky. Prihlásený používateľ môže pridávať a editovať svoje príspevky.

1. Prihlasovanie
    - Vytvorte potomka triedy `SessionAuthenticator` a upravte proces prihlasovania tak, aby bol používateľ prihlásený ak sa jeho login a heslo rovnajú.
    - Opravte nastavenia aplikácie tak, aby sa používal nový spôsob prihlásenia.
    - Položku pre pridanie príspevkov zobrazte iba prihláseným.
    - Všetky akcie (okrem index) v kontroléri príspevkov budú iba pre prihlásených

2. Zobrazte autora postu
    - Upravte model pre príspevky tak, aby si pamätal login jeho autora
    - Autora zobrazte v príspevkoch na home page
    - Autora doplníme pri pridávaní nového príspevku

3. Oprava lajkovania
    - Upravte logiku lajkovania tak, aby lajkovať mohol len prihlásený používateľ
    - Upravte logiku lajkovania tak, aby používateľ mohol lajknúť príspevok len raz

4. Pridanie autorizácie
    - Každý používateľ môže meniť a mazať len svoje príspevky
    - Obmedzte príslušné akcie k príspevkom na úvodnej stránke

## Použitý framework

Cvičenie používa framework vaííčko dostupný na repozitári
[https://github.com/thevajko/vaiicko](https://github.com/thevajko/vaiicko).
