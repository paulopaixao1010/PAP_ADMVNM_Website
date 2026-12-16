DROP DATABASE if EXISTS inscricao;

CREATE DATABASE if NOT EXISTS inscricao;
USE inscricao;

CREATE TABLE if NOT EXISTS admin(
	id int(5) NOT NULL AUTO_INCREMENT PRIMARY KEY,
	username varchar(50) NOT NULL,
	passcode varchar(500) NOT NULL);

CREATE TABLE if NOT EXISTS modalidades (
	idModalidade INT(5) NOT NULL AUTO_INCREMENT PRIMARY KEY,
	modalidade VARCHAR(40) NOT null
);

CREATE TABLE IF NOT EXISTS form (
  idForm int(11) PRIMARY KEY AUTO_INCREMENT,
  nome VARCHAR(200) NOT NULL,
  dataNascimento date NOT NULL,
  idModalidade int(5) NOT NULL,
  telefone VARCHAR(13) NOT NULL,
  email VARCHAR(50) NOT NULL,
  FOREIGN KEY (idModalidade) REFERENCES modalidades(idModalidade)
); 

INSERT INTO modalidades (modalidade) VALUES ("Futebol"), 
											("Futsal");

CREATE TABLE  IF NOT EXISTS posicoes(
	idPosicao INT(5) NOT NULL AUTO_INCREMENT PRIMARY KEY,
	posicao VARCHAR(40) NOT null
	);

CREATE TABLE IF NOT EXISTS jogador (
  idJogador int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  idPosicao INT(5) NOT NULL, 
  Pnome varchar(200) NOT NULL,
  Unome varchar(200) NOT NULL,
  numero int(2) NOT NULL,
  idModalidade int(5) NOT NULL,
  imagem longblob NOT NULL,
  FOREIGN KEY (idModalidade) REFERENCES modalidades (idModalidade),
  FOREIGN KEY(idPosicao) REFERENCES posicoes(idPosicao)
);

INSERT INTO posicoes (posicao) VALUES ("Guarda-Redes"), 
											("Defesa"),
											("Medio"),
											("Avancado"),
											("Fixo"),
											("Ala"),
											("Pivo");
											
