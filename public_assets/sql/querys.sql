create database digital_garden_poo;
use digital_garden_poo;

create table utilisateurs(
    id int primary key auto_increment,
    nomComplet varchar(50) not null,
    nomUtilisateur varchar(50) unique,
    motDePasse varchar(50) not null,
    statut varchar(50) check(statut in ('en_attente', 'actif', 'bloque')) default 'en_attente',
    dateInscription date default (curdate())
);

create table roles(
    id int primary key auto_increment,
    role varchar(50) check(role in ('gardener', 'admine')) default 'gardener'
);


create table utilisateurRoles(
   id int primary key auto_increment,
   idUtilisateur int ,
   idRole int ,
   constraint FK_utilisateurs foreign key (idUtilisateur) references utilisateurs(id),
   constraint FK_roles foreign key (idRole) references roles(id)
);

drop table utilisateurRoles;

create table themes (
    id int primary key auto_increment,
    idUtilisateur int ,
    titre varchar(50) not null,
    couleur varchar(50) not null,
    description varchar(200) not null,
    constraint FK_utilisateurs foreign key (idUtilisateur) references utilisateurs (id)
);

create table notes (
    id int primary key auto_increment,
    idTheme int ,
    titre varchar(50) not null,
    importance int ,
    contenu text not null,
    dateCreation date default (curdate()),
    constraint CK_importance check (importance between 0 and 5),
    constraint FK_themes foreign key (idTheme) references themes (id)
);