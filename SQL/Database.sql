CREATE DATABASE WebShop;
Use WebShop;

-- Tabelle für Produktkategorien
CREATE TABLE Kategorie(
	KategorieID INT,
    Bezeichnung VARCHAR(50),
    
    PRIMARY KEY (KategorieID)
);

-- Tabelle für den Bestellstatus
CREATE TABLE Bestellstatus(
	BestellstatusID INT,
    Statusbezeichnung VARCHAR(30),
    
    PRIMARY KEY (BestellstatusID)
);

-- Kundentabelle, die jetzt auch eine Telefonnummer hat
CREATE TABLE Kunde(
	KundenID INT,
    Name VARCHAR(30),
    Vorname VARCHAR(30),
    Adresse VARCHAR(30),
    Ort VARCHAR(30),
    PLZ CHAR(5),
    Email VARCHAR(50) UNIQUE,
    Telefon VARCHAR(20),
    
    PRIMARY KEY (KundenID)
);

-- Artikel-Tabelle mit zusätzlichen Feldern
CREATE TABLE Artikel(
	ArtikelID INT,
    Bezeichnung VARCHAR(50),
    Beschreibung TEXT,
    BildURL VARCHAR(255),
    Preis DECIMAL(10, 2),
    Lagerbestand INT,
    KategorieID INT,
    
    PRIMARY KEY (ArtikelID),
    FOREIGN KEY (KategorieID) REFERENCES Kategorie(KategorieID)
);

-- Tabelle für die Benutzer mit sicherem Passwortfeld und Primärschlüssel
CREATE TABLE Benutzer(
    BenutzerID INT,
    Username VARCHAR(50) UNIQUE,
    Passwort VARCHAR(255), -- Längeres Feld für sicheres Passwort-Hashing
    KundenID INT,
    
    PRIMARY KEY (BenutzerID),
    FOREIGN KEY(KundenID) REFERENCES Kunde(KundenID)
);

-- Tabelle für den Warenkorb (temporäre Artikel)
CREATE TABLE Warenkorb(
    BenutzerID INT,
    ArtikelID INT,
    Menge INT,
    
    PRIMARY KEY (BenutzerID, ArtikelID),
    FOREIGN KEY (BenutzerID) REFERENCES Benutzer(BenutzerID),
    FOREIGN KEY (ArtikelID) REFERENCES Artikel(ArtikelID)
);

-- Bestell-Tabelle
CREATE TABLE Bestellung(
	BestellID INT,
    KundenID INT,
    BestellDatum DATETIME,
    BestellstatusID INT DEFAULT 1,
    
    PRIMARY KEY (BestellID),
    FOREIGN KEY (KundenID) REFERENCES Kunde(KundenID),
    FOREIGN KEY (BestellstatusID) REFERENCES Bestellstatus(BestellstatusID)
);

-- Zahlungstabelle zur Verfolgung von Transaktionen
CREATE TABLE Zahlung(
    ZahlungsID INT,
    BestellID INT,
    Zahlungsdatum DATETIME,
    Betrag DECIMAL(10, 2),
    Zahlungsmethode VARCHAR(50),
    
    PRIMARY KEY (ZahlungsID),
    FOREIGN KEY (BestellID) REFERENCES Bestellung(BestellID)
);

-- n:m-Tabelle zwischen Artikel und Bestellung
CREATE TABLE Artikel_Bestellung(
	BestellID INT,
    ArtikelID INT,
    Menge INT,
    
    PRIMARY KEY (BestellID, ArtikelID),
    FOREIGN KEY (BestellID) REFERENCES Bestellung(BestellID),
    FOREIGN KEY (ArtikelID) REFERENCES Artikel(ArtikelID)
);

-- Tabelle für Bewertungen von Artikeln
CREATE TABLE Bewertung(
    BewertungsID INT,
    ArtikelID INT,
    BenutzerID INT,
    Sterne INT, -- z.B. 1 bis 5 Sterne
    Kommentar TEXT,
    Datum DATETIME,
    
    PRIMARY KEY (BewertungsID),
    FOREIGN KEY (ArtikelID) REFERENCES Artikel(ArtikelID),
    FOREIGN KEY (BenutzerID) REFERENCES Benutzer(BenutzerID)
);
