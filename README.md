# Digitaler Schülerausweis (Google, Apple) mit WalletStudentID

Dieses Projekt stellt eine Schnittstelle zwischen der Schule/dem Schulverwaltungsprogramm und dem [WalletStudentID](https://dsv-bw.hhs.karlsruhe.de/walletstudentid.html) zur Ausgabe von Apple/Google-Wallet-Schülerausweisen dar.

Installation und Benutzeranleitung finden sich im [docs-Ordner](docs/INSTALL.md).

Die folgenden Schaubilder stellen die unterstützten Vorgänge schematisch dar:

## Registrierung
Die Schülerausweise können über eine ID, welche etwa aus dem Schulverwaltungsprogramm automatisch erzeugt wird, registriert werden. Es sind keine vorbereitenden Import- und Re-Import-Läufe erforderlich:

![Registierung: 1. Abscannen QR-Code, 2. Auswahl Wallet-Typ, 3. Ausweis in Wallet](docs/Registrierung.png)

## Verifizierung
Eine Überprüfung des Ausweises erfolgt über die Schulhomepage durch einen nachgelagerten Server, auf dem eine aktuelle Schülerliste aus dem Schulverwaltungsprogramm hinterlegt ist. Die Prüfseite zeigt nur Gültigkeit, Ausweisnummer und Initialen; die Schülerliste verlässt das Schulnetz nicht.

![Verifizierung: 1. Abscannen QR-Code Ausweis, 2. Bestätigungsseite auf Schul-Homepage](docs/Verifizierung.png)

## Vorteile
Der Vorteil des Systems ist, dass nicht der ganze Datenbestand aller Schülerinnen und Schüler in WalletStudentID, Apple und Google importiert werden muss, sondern nur die Datensätze in abgerufen werden gelangen, deren Nutzer diesem ausdrücklich zugestimmt haben und die den digitalen Schülerausweis auch nutzen wollen.

Die verify-Funktion stellt einen weiteren Vorteil für eine bessere Akzeptanz der digitalen Schülerausweise dar. Wird der Ausweis-QR-Code gescannt, so erfolgt eine Gültigkeitsprüfung auf der Schulhomepage. Diese kann (je nach Aktualität des Datenexports aus dem Schulverwaltungsprogramm) tagesaktuell erfolgen.

## Architektur
Um möglichst keine Schülerdaten auf exponierten Servern lagern zu müssen, ist die Architektur des Registrierungssystems so aufgebaut, dass ein nachgelagerter Server die Schülerliste verwaltet und dem Frontend auf der Homepage nur Gültigkeit, Initialen und – für die Registrierung – das Geburtsdatum mitteilt. Beim Ausstellen eines Ausweises gehen Name, Geburtsdatum und Gültigkeit an den WalletStudentID-Server (bei Google Wallet zusätzlich an Google). Ebenso erfolgt die Registrierung eines Wallet-Passes in WalletStudentID aus dem nachgelagerten System.

![Systemarchitektur](docs/Architektur.svg)

*Performance:* ein erfolgreicher Verify-Aufruf benötigt 22ms ohne Webserver-Overhead. Verify-Aufrufe auf nicht existierende IDs werden per rate limit gedrosselt. Neue Registrierungs-Aufrufe sind durch den nachgelagerten Web-Request auf die WalletStudentID- und Google/Apple-Server langsamer. Registierungs-Aufrufe auf bereits ausgestellte Passes werden durch den Datenbank-Abruf auch innerhalb von 22ms bereit gestellt. Der Abruf der Download-URLs beinhaltet dann wieder einen nachgelagerten Web-Request.

## Installationsanleitung
Findet sich [hier im docs-Ordner](docs/INSTALL.md).