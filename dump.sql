DROP TABLE IF EXISTS AnimeList;
DROP TABLE IF EXISTS MangaList;
DROP TABLE IF EXISTS Users;
DROP TABLE IF EXISTS Blog;
DROP TABLE IF EXISTS Anime;
DROP TABLE IF EXISTS Manga;
DROP TABLE IF EXISTS Notifications;


CREATE TABLE IF NOT EXISTS Users (
	id INT NOT NULL AUTO_INCREMENT,
	login VARCHAR(50) NOT NULL UNIQUE,
	password VARCHAR(255) NOT NULL, 
	avatar VARCHAR(255),
	PRIMARY KEY(id)
);

CREATE TABLE IF NOT EXISTS Anime (
	id INT NOT NULL AUTO_INCREMENT,
	name VARCHAR(255) NOT NULL,
	synopsis VARCHAR(1024) NOT NULL,
	releaseDate DATE NOT NULL,
	user_score DOUBLE NOT NULL,
	studio VARCHAR(255),
	genre VARCHAR(50),
	length INT,
	status INT NOT NULL,
	cover varchar(255),
	PRIMARY KEY(id)
);

CREATE TABLE IF NOT EXISTS Manga (
	id INT NOT NULL AUTO_INCREMENT,
	name VARCHAR(255) NOT NULL,
	synopsis VARCHAR(1024) NOT NULL,
	releaseDate DATE NOT NULL,
	score DOUBLE NOT NULL,
	author VARCHAR(255),
	genre VARCHAR(50),
	length INT,
	status INT NOT NULL,
	cover varchar(255),
	PRIMARY KEY(id)
);

CREATE TABLE IF NOT EXISTS Blog (
	id INT NOT NULL AUTO_INCREMENT,
	title VARCHAR(255) NOT NULL,
	content VARCHAR(1024) NOT NULL,
	releaseDate DATE NOT NULL,
	PRIMARY KEY(id)
);

CREATE TABLE IF NOT EXISTS AnimeList (
	anime_id INT NOT NULL,
	user_score DOUBLE NOT NULL,
	status VARCHAR(3) NOT NULL, -- AWA : Anime Watching
	owner_id INT NOT NULL,
	isFavourite BOOLEAN DEFAULT false,
	FOREIGN KEY (anime_id) 
	REFERENCES Anime(id)
		ON UPDATE CASCADE
		ON DELETE RESTRICT,
	FOREIGN KEY (owner_id) 
	REFERENCES Users(id)
		ON UPDATE CASCADE
		ON DELETE RESTRICT,
	UNIQUE (anime_id, owner_id)
);

CREATE TABLE IF NOT EXISTS MangaList (
	manga_id INT NOT NULL,
	user_score DOUBLE NOT NULL,
	status VARCHAR(3) NOT NULL, -- MRE : Manga Reading
	owner_id INT NOT NULL,
	isFavourite BOOLEAN DEFAULT false,
	FOREIGN KEY (manga_id) 
	REFERENCES Manga(id)
		ON UPDATE CASCADE
		ON DELETE RESTRICT,
	FOREIGN KEY (owner_id) 
	REFERENCES Users(id)
		ON UPDATE CASCADE
		ON DELETE RESTRICT,
	UNIQUE (manga_id, owner_id)
);

CREATE TABLE IF NOT EXISTS Notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  message VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
);


INSERT INTO Users (id, login, password, avatar)
VALUES (1, 'admin', '$2y$10$Wzqae9zoORCjkcdjb.USYuvdZFJtOvEtC5p2.1tLOeuCTxuEakpHK', 'https://i.imgur.com/zpVuSXh.jpg');

INSERT INTO Anime (name, synopsis, releaseDate, user_score, studio, genre, length, status, cover)
VALUES ('Attack on Titan', 'After his hometown is destroyed and his mother is killed, young Eren Yeager vows to cleanse the earth of the giant humanoid Titans that have brought humanity to the brink of extinction.', '2013-04-07', 9.0, 'Wit Studio', 'Action', 25, 1, 'https://i.imgur.com/BkynEXy.jpg');

INSERT INTO Anime (name, synopsis, releaseDate, user_score, studio, genre, length, status, cover)
VALUES ('Nier: Automata', 'Set during a proxy war between alien-created Machines and human-crafted androids. It focuses on the actions of combat android 2B and scanner android 9S as they explore Earth and fight threats.', '2023-01-08', 7.48, 'A-1 Pictures', 'Action', 23, 1, 'https://i.imgur.com/5gFzzO4.jpg');

INSERT INTO Anime (name, synopsis, releaseDate, user_score, studio, genre, length, status, cover)
VALUES ('Shinsekai Yori', 'In the town of Kamisu 66, 12-year-old Saki Watanabe has just awakened to her psychic powers and is relieved to rejoin her friends at Sage Academy. However, unease looms as Saki begins to question the fate of those unable to awaken to their powers.', '2012-09-29', 8.29, 'A-1 Pictures', 'Drama', 22, 1, 'https://i.imgur.com/66wRhbN.jpg');

INSERT INTO Anime (name, synopsis, releaseDate, user_score, studio, genre, length, status, cover)
VALUES ('Code Geass', 'In the year 2010, the Holy Empire of Britannia is establishing itself as a dominant military nation, starting with the conquest of Japan. Lelouch Lamperouge finds himself caught in a crossfire and embarks upon a perilous journey as the masked vigilante known as Zero.', '2006-10-06', 8.70, 'Sunrise', 'Action', 24, 1, 'https://i.imgur.com/IewNMML.jpg');


INSERT INTO Anime (name, synopsis, releaseDate, user_score, studio, genre, length, status, cover)
VALUES ('Fate/stay night: Unlimited Blade Works', 'The Holy Grail War is a battle royale among seven magi who serve as Masters. Masters command Heroic Spirits known as Servants to fight for them in battle. In the Fifth Holy Grail War, Rin Toosaka is among the magi entering the competition. With her Servant, Archer, she hopes to obtain the ultimate prize—the Holy Grail. One of Rin''s classmates, Shirou Emiya, accidentally enters the competition and ends up commanding a Servant of his own known as Saber. As they find themselves facing mutual enemies, Rin and Shirou decide to form a temporary alliance as they challenge their opponents in the Holy Grail War.', '2014-10-04', 8.19, 'ufotable', 'Action', 26, 1, 'https://i.imgur.com/BEXQNG6.jpg');

INSERT INTO Anime (name, synopsis, releaseDate, user_score, studio, genre, length, status, cover)
VALUES ('Elfen Lied', 'Lucy is a special breed of human referred to as "Diclonius," born with a short pair of horns and invisible telekinetic hands that lands her as a victim of inhumane scientific experimentation by the government. However, once circumstances present her an opportunity to escape, Lucy unleashes a torrent of bloodshed as she escapes her captors. During her breakout, she receives a crippling head injury that leaves her with a split personality: someone with the mentality of a harmless child possessing limited speech capacity. In this state of instability, she stumbles upon two college students who unknowingly take an injured fugitive into their care.', '2004-07-25', 7.49, 'Arms', 'Action, Drama, Horror, Romance', 13, 1, 'https://i.imgur.com/3e1zkDP.jpg');


INSERT INTO Manga (name, synopsis, releaseDate, score, author, genre, length, status, cover)
VALUES ('My Home Hero', 'Tetsuo Tosu, an ordinary salaryman, discovers his daughter has been physically abused by her boyfriend. After accidentally killing him to protect her daughter, Tetsuo gets embroiled in the criminal world.', '2017-05-29', 7.93, 'Naoki Yamakawa', 'Drama', 22, 1, 'https://i.imgur.com/qJ5I48k.jpg');

INSERT INTO Manga (name, synopsis, releaseDate, score, author, genre, length, status, cover)
VALUES ('Mashle: Magic and Muscles', 'In a magic-dominated world, young and powerless Mash Burnedead is a threat to the gene pool and must be purged. He spends every day training his body to compete with magic itself.', '2020-01-27', 7.93, 'Hajime Komoto', 'Adventure', 22, 1, 'https://i.imgur.com/VMIG6l5.jpg');

INSERT INTO Manga (name, synopsis, releaseDate, score, author, genre, length, status, cover)
VALUES ('Welcome to Japan, Ms. Elf!', 'Kazuhiro Kitase enters a wondrous world within his dreams and goes on thrilling adventures. One day, he goes on an adventure with an elf girl he became friends with in his dream world.', '2017-05-29', 7.93, 'Makishima Suzuki', 'Adventure', 22, 1, 'https://i.imgur.com/ud01eEc.jpg');

INSERT INTO Manga (name, synopsis, releaseDate, score, author, genre, length, status, cover)
VALUES ('Air Gear', 'Itsuki Minami is the toughest kid at Higashi Junior High School and lives with the mysterious and sexy Noyamano sisters. The story follows their use of Air Trecks, an in-universe invention derived from inline skates.', '2002-11-06', 7.93, 'Oh! great', 'Action', 37, 1, 'https://i.imgur.com/eSebZGE.jpg');

INSERT INTO Manga (name, synopsis, releaseDate, score, author, genre, length, status, cover)
VALUES ('Shingetsutan Tsukihime', 'Shiki Toono awakens in a hospital to find the walls and people around him covered in black lines. Unable to recall his past memories, Shiki is told that he survived a fatal car accident. His attraction to the lines leads him to trace over an object, revealing his ability to destroy it. After realizing only he is able to see these lines, Shiki is given a pair of glasses to mask them before starting a new life with his relatives. Eight years later, the death of his father leads Shiki back to the Toono mansion. One day, leaving school due to anxiety, he passes by a mysterious woman. A sudden urge overtakes him and once again he uses his ability to trace the lines that cover her. Soon after he wakes up in the mansion questioning whether what had transpired was a dream or reality.', '2003-08-21', 8.18, 'Type-Moon (Story), Nasu, Kinoko (Story), Sasaki, Shonen (Story & Art)', 'Action, Horror, Romance, Supernatural', 74, 1, 'https://i.imgur.com/wTGHoBY.jpg');


INSERT INTO Blog (title, content, releaseDate)
VALUES ('New Website Launch', 'We are excited to announce the launch of our new website!', '2023-04-08');

INSERT INTO Blog (title, content, releaseDate)
VALUES ('Blog Testing', 'We are currently testing our new blog. Stay tuned for updates!', '2023-04-08');