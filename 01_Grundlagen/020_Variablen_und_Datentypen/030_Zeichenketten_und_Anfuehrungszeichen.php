<?php
/*

Erstelle eine personalisierte Begrüßungsnachricht mithilfe von Variableninterpolation mit doppelten Anführungszeichen.

Die folgende Eingabe wird bereitgestellt:

    -> Der Name einer Person als String

Erstelle eine Variable namens $name und weise ihr den Eingabewert zu.
Dann erstelle eine zweite Variable namens $greeting, die doppelte Anführungszeichen verwendet,
um die Variable $name direkt in den String einzubetten.

Die Begrüßung soll genau folgendes Format haben:

    Welcome to PHP, [name]!

Gib die Begrüßung mit echo aus.

Beispiel: Wenn die Eingabe "Sarah" ist, soll die Ausgabe lauten:

Welcome to PHP, Sarah!'
*/

// Eingabe lesen
$name = trim(fgets(STDIN));

// TODO: Schreibe hier deinen Code
// Erstelle die Variable $greeting mit doppelten Anführungszeichen und Variableninterpolation
$greeting = "Welcome to PHP, $name!";

// Gib die Begrüßung aus
echo $greeting;
?>