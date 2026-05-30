CREATE DATABASE IF NOT EXISTS oracle_ai CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE oracle_ai;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS divination_records;
DROP TABLE IF EXISTS prompt_templates;
DROP TABLE IF EXISTS tarot_cards;
DROP TABLE IF EXISTS fortune_sticks;
DROP TABLE IF EXISTS iching_hexagrams;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','user') NOT NULL DEFAULT 'user',
  status ENUM('active','disabled') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE iching_hexagrams (
  id INT AUTO_INCREMENT PRIMARY KEY,
  number INT NOT NULL,
  name VARCHAR(80) NOT NULL,
  symbol VARCHAR(20) DEFAULT '',
  meaning TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE fortune_sticks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  stick_number INT NOT NULL,
  level VARCHAR(30) NOT NULL,
  poem TEXT NOT NULL,
  explanation TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE tarot_cards (
  id INT AUTO_INCREMENT PRIMARY KEY,
  card_name VARCHAR(80) NOT NULL,
  upright_meaning TEXT NOT NULL,
  reversed_meaning TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE prompt_templates (
  id INT AUTO_INCREMENT PRIMARY KEY,
  method VARCHAR(30) NOT NULL,
  template_text TEXT NOT NULL,
  status ENUM('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE divination_records (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  question TEXT NOT NULL,
  category VARCHAR(30) NOT NULL,
  method VARCHAR(30) NOT NULL,
  result_id INT NOT NULL,
  result_name VARCHAR(120) NOT NULL,
  ai_response MEDIUMTEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_records_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users(name,email,password,role,status) VALUES
('系統管理員','admin@example.com','$2y$12$jcSqn4XnNLbLh5QylIt5H.lVCNW8njBDcD.9E4PlACOMO4Z5i1FLm','admin','active'),
('測試使用者','user@example.com','$2y$12$jcSqn4XnNLbLh5QylIt5H.lVCNW8njBDcD.9E4PlACOMO4Z5i1FLm','user','active');
-- 預設密碼皆為 admin1234

INSERT INTO iching_hexagrams(number,name,symbol,meaning) VALUES
(1,'乾為天','☰☰','剛健進取，適合主動規劃，但要避免過度自信。'),
(2,'坤為地','☷☷','包容承載，宜穩紮穩打，先累積資源再行動。'),
(3,'水雷屯','☵☳','初期艱難，事情正在成形，宜耐心建立基礎。'),
(4,'山水蒙','☶☵','資訊不足，需學習、請教與釐清問題。'),
(5,'水天需','☵☰','等待時機，準備比衝動更重要。'),
(6,'天水訟','☰☵','容易爭執，宜保留證據、理性溝通。'),
(7,'地水師','☷☵','需要紀律與組織，適合建立團隊與規則。'),
(8,'水地比','☵☷','重視合作，找到可信任的夥伴會更順。'),
(9,'風天小畜','☴☰','小有阻礙，先累積小成果，不宜急進。'),
(10,'天澤履','☰☱','謹慎行事，守禮守分可避開風險。'),
(11,'地天泰','☷☰','局勢通順，適合推進計畫與建立成果。'),
(12,'天地否','☰☷','溝通卡住，暫時不宜硬碰硬。'),
(13,'天火同人','☰☲','與人合作有利，適合公開透明地溝通。'),
(14,'火天大有','☲☰','資源充足，但需善用而非炫耀。'),
(15,'地山謙','☷☶','謙遜低調，能得到他人支持。'),
(16,'雷地豫','☳☷','士氣上升，但需防止樂觀過頭。');

INSERT INTO fortune_sticks(stick_number,level,poem,explanation) VALUES
(1,'上上','雲開月出照前程，心正自然路自明。','近期氣勢轉佳，適合把握機會，但仍需務實。'),
(2,'中平','春風未到花先待，靜守時機莫強求。','目前先等待與準備，避免急躁。'),
(3,'中吉','行人路上逢知己，事有轉機在後期。','貴人或合作機會逐漸出現。'),
(4,'下平','水深舟小宜回避，莫把風波作坦途。','風險偏高，先降低投入與衝突。'),
(5,'上吉','一念堅持開遠路，千山過後見晴空。','只要持續投入，會慢慢看見成果。');

INSERT INTO tarot_cards(card_name,upright_meaning,reversed_meaning) VALUES
('愚者','新的開始、冒險、保持開放心態。','衝動、準備不足、逃避責任。'),
('魔術師','資源整合、主動創造、表達能力。','操控、分心、能力未整合。'),
('女祭司','直覺、沉澱、隱藏資訊。','資訊不透明、忽略內在感受。'),
('皇帝','秩序、責任、制度與掌控。','僵化、控制慾、壓力過大。'),
('力量','耐心、勇氣、自我管理。','信心不足、情緒失控。'),
('星星','希望、療癒、長期願景。','失望、目標模糊、需要休息。');

INSERT INTO prompt_templates(method,template_text,status) VALUES
('default','你是一位理性、溫和、具有心理諮詢風格的卜卦解讀助手。不可宣稱能預測未來。請輸出白話解讀、情勢分析、行動建議、風險提醒與一句鼓勵語。','active');
