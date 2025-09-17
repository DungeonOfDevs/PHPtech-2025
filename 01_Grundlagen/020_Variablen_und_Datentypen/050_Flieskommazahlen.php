<?php
/*
Erstelle ein Produkt-Preissystem mit Float-Variablen, um den Endpreis mit Steuer zu berechnen.

Die folgenden Eingaben werden bereitgestellt:

    - Basispreis als String
    - Steuersatz als String (als Dezimalzahl, z. B. "0.08" für 8 %)

Erstelle drei Float-Variablen:

    - $basePrice – weise den ersten Eingabewert zu
    - $taxRate – weise den zweiten Eingabewert zu
    - $finalPrice – berechne ihn, indem du den Steuerbetrag zum Basispreis addierst

Zur Berechnung des Endpreises multipliziere den Basispreis mit dem Steuersatz, um den Steuerbetrag zu erhalten, und addiere diesen dann zum Basispreis.

Gib jede Variable in genau diesem Format in einer eigenen Zeile aus:

    Basispreis: [basePrice]
    Steuersatz: [taxRate]
    Endpreis: [finalPrice]

Beispiel: Wenn die Eingaben "29.99" und "0.075" sind, soll die Ausgabe lauten:

    Basispreis: 29.99
    Steuersatz: 0.075
    Endpreis: 32.23925
 */

// Eingabe lesen
$basePrice = floatval(fgets(STDIN));
$taxRate = floatval(fgets(STDIN));

// TODO: Schreibe hier deinen Code, um den Endpreis zu berechnen
$finalPrice = ($basePrice * $taxRate) + $basePrice;


// Ergebnisse ausgeben
echo "Basispreis: " . $basePrice . "\n";
echo "Steuersatz: " . $taxRate . "\n";
echo "Endpreis: " . $finalPrice . "\n";
?>
