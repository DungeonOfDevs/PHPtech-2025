<?php
/*
Erstelle ein Programm, das nach dem Namen und dem Alter des Benutzers fragt und anschließend eine personalisierte Nachricht anzeigt.

Dein Programm soll:

    1. Den Benutzer fragen: „Wie heißt du? “
        → Speichere die Eingabe in einer Variablen namens $userName

    2. Den Benutzer fragen: „Wie alt bist du? “
        → Speichere die Eingabe in einer Variablen namens $userAge

    3. Die Nachricht ausgeben:
        ->„Schön, dich kennenzulernen, [Name]! Du bist [Alter] Jahre alt.“

Beispiel: Wenn der Benutzer "Alice" als Namen und "25" als Alter eingibt, soll die Ausgabe so aussehen:

Wie heißt du? Alice
Wie alt bist du? 25
Schön, dich kennenzulernen, Alice! Du bist 25 Jahre alt.

Denke daran, trim(fgets(STDIN)) zu verwenden, um saubere Eingaben vom Benutzer zu erhalten.
 */

// TODO: Schreibe hier deinen Code
// Frage nach dem Namen des Benutzers
echo "Wie heißt du? ";
$userName = trim(fgets(STDIN));

// Frage nach dem Alter des Benutzers
echo "Wie alt bist du? ";
$userAge = trim(fgets(STDIN));

// Gib die personalisierte Nachricht aus
echo "Schön, dich kennenzulernen, " . $userName . "! Du bist " . $userAge . " Jahre alt.";
?>