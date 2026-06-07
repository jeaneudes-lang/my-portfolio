
-- les tables 

CREATE TABLE  admin(
    Id_Admin int Primary key AUTO_INCREMENT,
	Nom_admin	varchar(50),
	Email_admin varchar(100) unique,
	Motdepasse_admin varchar(255)
);

CREATE TABLE  competence(
    Id_competence int Primary key 	AUTO_INCREMENT,
	Titre_competence varchar(20),	
	Contenu_competence varchar(500)	
);

CREATE TABLE  info_perso(
    Id_info  int Primary key AUTO_INCREMENT	,
	Nom_info	varchar(50),
	Desc_info	varchar(1000),					
	Localisation_info	varchar(100),				
	EmailPro_info	varchar(100),
	Github_info	varchar(100),
	Whatsapp_info	varchar(255)	
);

CREATE TABLE messages(
    Id_message 	int	Primary key AUTO_INCREMENT,
	Titre_message	varchar(20)	,	
	Contenu_message	varchar(500),			
	Id_visiteur int,
    FOREIGN KEY Id_visiteur REFERENCES visiteur(Id_visiteur)
);

CREATE TABLE visiteur(
    Id_visiteur int Primary key AUTO_INCREMENT,	
	Nom_visiteur	varchar(50)	,
	Email_visiteur varchar(100) unique,
	Id_Admin int,

    FOREIGN KEY Id_Admin REFERENCES admin(Id_Admin)

);

CREATE TABLE realisation(
    Id_realisation 	int	Primary key	AUTO_INCREMENT	,
	Theme_realisation	varchar(20)	,
	Titre_realisation	varchar(20)	,
	Contenu_realisation	varchar(500)
)

-- les procedures
