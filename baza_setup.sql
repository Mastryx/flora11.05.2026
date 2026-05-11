-- ════════════════════════════════════════════
--  Flora Kwiaciarnia – setup bazy danych
--  Uruchom ten plik w phpMyAdmin (zakładka SQL)
-- ════════════════════════════════════════════

CREATE DATABASE IF NOT EXISTS flora_kwiaciarnia
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_polish_ci;

USE flora_kwiaciarnia;

-- Tabela użytkowników (klientów)
CREATE TABLE IF NOT EXISTS uzytkownicy (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  imie       VARCHAR(100) NOT NULL,
  nazwisko   VARCHAR(100) NOT NULL,
  email      VARCHAR(150) NOT NULL UNIQUE,
  haslo      VARCHAR(255) NOT NULL,
  data_rej   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela produktów
CREATE TABLE IF NOT EXISTS produkty (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  nazwa        VARCHAR(200) NOT NULL,
  opis         TEXT,
  cena         DECIMAL(10,2) NOT NULL,
  emoji        VARCHAR(10)  DEFAULT '🌸',
  zdjecie      VARCHAR(255) DEFAULT NULL,
  badge        VARCHAR(50)  DEFAULT NULL,
  aktywny      TINYINT(1)   DEFAULT 1,
  data_dodania TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
);

-- Tabela ulubionych
CREATE TABLE IF NOT EXISTS ulubione (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT NOT NULL,
  produkt_id INT NOT NULL,
  UNIQUE KEY uniq_fav (user_id, produkt_id),
  FOREIGN KEY (user_id)    REFERENCES uzytkownicy(id) ON DELETE CASCADE,
  FOREIGN KEY (produkt_id) REFERENCES produkty(id)    ON DELETE CASCADE
);

-- Tabela zamówień
CREATE TABLE IF NOT EXISTS zamowienia (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  nr            VARCHAR(20)   NOT NULL,
  user_id       INT           DEFAULT NULL,
  imie          VARCHAR(100)  NOT NULL,
  nazwisko      VARCHAR(100),
  email         VARCHAR(150)  NOT NULL,
  adres         VARCHAR(255)  NOT NULL,
  data_dostawy  DATE          NOT NULL,
  godzina       VARCHAR(20),
  dedykacja     TEXT,
  produkty      TEXT          NOT NULL,
  suma          DECIMAL(10,2) NOT NULL,
  status        VARCHAR(50)   DEFAULT 'w realizacji',
  data_zlozenia TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES uzytkownicy(id) ON DELETE SET NULL
);
