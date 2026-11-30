# VAII cvičenie 09

Momentálne je otvorená vetva __SOLUTION__, ktorá obsahuje _štartér_. Riešenie obsahuje vetva __MASTER__.

## Zadanie

Východiskom je aplikácia z cvičenia 08. Doplnite prihlasovanie použivateľov. Autorizáciu pre pridávanie a editáciu príspevkov. 
Používateľ, ktorý nie je prihlásený, môže len prezerať príspevky. Prihlásený používateľ môže pridávať a editovať svoje príspevky.

1. Prihlasovanie
    - Vytvorte potomka triedy `SessionAuthenticator` a upravte proces prihlasovania tak, aby bol používateľ prihlásený ak sa jeho login a heslo rovnajú.
    - Opravte nastavenia aplikácie tak, aby sa používal nový spôsob prihlásenia.
    - Položku pre pridanie postu zobrazte iba prihláseným.
    - Všetky akcie (okrem index) v kontrolery postov budú iba pre prihlásených

2. Zobrazte autora postu
    - Upravte model pre posty tak, aby si pamätal login jeho autora
    - Autora zobrazte v postoch na home page
    - Autora doplníme pri pridávaní nového postu

3. Oprava lajkovania
    - Upravte logiku lajkovania tak, aby lajkovať mohol len prihlásený používateľ
    - Upravte logiku lajkovania tak, aby používateľ mohol lajknúť príspevok len raz
    - Opätovným kliknutím na lajk ho používateľ odoberie

4. Pridanie authorizacie
    - Update a Delete operácie nad postom, môže len jeho prihlásený autor
    - Doplňte príslušné akcie k postom na úvodnej stránke

## Prihlasovanie

Prihlásiť sa možno ľubovoľným neprázdnym menom a rovnakým heslom, napríklad `jana` / `jana`.
Meno môže mať najviac 200 znakov a nesmie začínať ani končiť medzerou. Rozlišujú sa veľké
a malé písmená. Ide iba o výučbové prihlasovanie, ktoré neoveruje skutočnú totožnosť a nie je
vhodné pre produkčné použitie.

## Použitý framework

Cvičenie používa framework vaííčko dostupný na repozitári
[https://github.com/thevajko/vaiicko](https://github.com/thevajko/vaiicko).
