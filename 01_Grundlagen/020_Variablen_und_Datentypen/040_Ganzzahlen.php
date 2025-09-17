<?php
/*
 Erstelle ein einfaches Inventar-Verfolgungssystem, das Integer-Variablen verwendet, um Produktmengen zu speichern.

Die folgenden Eingaben werden bereitgestellt:

    - Anfangsbestand als String
    - Verkaufte Artikel als String
    - Nachgefüllte Artikel als String

Erstelle drei Integer-Variablen:

    - $initialStock – weise den ersten Eingabewert zu
    - $itemsSold – weise den zweiten Eingabewert zu
    - $itemsRestocked – weise den dritten Eingabewert zu

Berechne den Endbestand, indem du die verkauften Artikel vom Anfangsbestand abziehst und die nachgefüllten Artikel addierst.
Speichere das Ergebnis in einer Variablen namens $finalStock.

Gib jede Variable in genau dieser Reihenfolge in einer eigenen Zeile aus:

Anfangsbestand: [initialStock]
Verkaufte Artikel: [itemsSold]
Nachgefüllte Artikel: [itemsRestocked]
Endbestand: [finalStock]

Beispiel: Wenn die Eingaben "100", "25" und "15" sind, soll die Ausgabe lauten:

Anfangsbestand: 100
Verkaufte Artikel: 25
Nachgefüllte Artikel: 15
Endbestand: 90
 */

// Eingaben einlesen
$initialStock = intval(fgets(STDIN));
$itemsSold = intval(fgets(STDIN));
$itemsRestocked = intval(fgets(STDIN));

// TODO: Schreibe hier deinen Code, um den Endbestand zu berechnen
$finalStock = $initialStock - $itemsSold + $itemsRestocked;

// Ergebnisse ausgeben
echo "Anfangsbestand: " . $initialStock . "\n";
echo "Verkaufte Artikel: " . $itemsSold . "\n";
echo "Nachgefüllte Artikel: " . $itemsRestocked . "\n";
echo "Endbestand: " . $finalStock . "\n";
?>
