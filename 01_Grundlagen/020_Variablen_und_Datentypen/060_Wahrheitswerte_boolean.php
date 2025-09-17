<?php
/*Erstelle ein Benutzerkonten-Statussystem, das mit Boolean-Variablen verschiedene Konto-Zustände verfolgt.

Die folgenden Eingaben werden bereitgestellt:

    - Verifizierungsstatus des Kontos als String ("true" oder "false")
    - Premium-Mitgliedschaftsstatus als String ("true" oder "false")
    - E-Mail-Benachrichtigungseinstellung als String ("true" oder "false")

Erstelle drei Boolean-Variablen:

    - $isVerified – weise den ersten Eingabewert als Boolean zu
    - $isPremium – weise den zweiten Eingabewert als Boolean zu
    - $emailNotifications – weise den dritten Eingabewert als Boolean zu

Gib jede Boolean-Variable in genau diesem Format in einer eigenen Zeile aus:

    Konto verifiziert: [true/false]
    Premium-Mitglied: [true/false]
    E-Mail-Benachrichtigungen: [true/false]

Beispiel: Wenn die Eingaben "true", "false" und "true" sind, soll die Ausgabe lauten:

    Konto verifiziert: true
    Premium-Mitglied: false
    E-Mail-Benachrichtigungen: true
*/

// Eingaben einlesen
$verificationStatus = trim(fgets(STDIN));
$premiumStatus = trim(fgets(STDIN));
$emailPreference = trim(fgets(STDIN));

// TODO: Schreibe hier deinen Code
// Wandle die String-Eingaben in Boolean-Variablen um
$isVerified = ($verificationStatus === "true");
$isPremium = ($premiumStatus === "true");
$emailNotifications = ($emailPreference === "true");

// Ergebnisse ausgeben
echo "Konto verifiziert: " . ($isVerified ? "true" : "false") . "\n";
echo "Premium-Mitglied: " . ($isPremium ? "true" : "false") . "\n";
echo "E-Mail-Benachrichtigungen: " . ($emailNotifications ? "true" : "false") . "\n";


