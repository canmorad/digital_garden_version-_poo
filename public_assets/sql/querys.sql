create database digital_garden_poo;

use digital_garden_poo;

create table utilisateurs (
    id int primary key auto_increment,
    nomComplet varchar(50) not null,
    nomUtilisateur varchar(50) unique,
    motDePasse varchar(50) not null,
    statut varchar(50) check (
        statut in (
            'en_attente',
            'actif',
            'bloque'
        )
    ) default 'en_attente',
    dateInscription date default(curdate())
);

create table roles (
    id int primary key auto_increment,
    role varchar(50) check (
        role in ('gardener', 'admine')
    ) default 'gardener'
);

create table utilisateurRoles (
    id int primary key auto_increment,
    idUtilisateur int,
    idRole int,
    constraint FK_utilisateurs foreign key (idUtilisateur) references utilisateurs (id),
    constraint FK_roles foreign key (idRole) references roles (id)
);

drop table utilisateurRoles;

create table themes (
    id int primary key auto_increment,
    idUtilisateur int,
    titre varchar(50) not null,
    couleur varchar(50) not null,
    description varchar(200) not null,
    constraint FK_utilisateurs foreign key (idUtilisateur) references utilisateurs (id)
);

alter table themes modify titre varchar(50) unique;

create table notes (
    id int primary key auto_increment,
    idTheme int,
    titre varchar(50) not null,
    importance int,
    contenu text not null,
    dateCreation date default(curdate()),
    constraint CK_importance check (importance between 0 and 5),
    constraint FK_themes foreign key (idTheme) references themes (id)
);

insert into roles (role) values ('gardener'), ('admine');

use digital_garden_poo;

insert into utilisateurs (nomComplet, nomUtilisateur, motDePasse, statut) values ('Aissa Benaissa', 'aissa123', 'aissa123', 'actif');



select * from notes;

select * from themes;

select * from utilisateurs;

update utilisateurs
set
    statut = 'actif',
    nomComplet = 'Morad Benaissa'
where
    nomUtilisateur = 'ffff';
;

select * from utilisateurRoles;

insert into
    themes (
        idUtilisateur,
        titre,
        description,
        couleur
    )
values (
        10,
        'Travail',
        'Notes professionnelles',
        '#3fe51eff'
    ),
    (
        10,
        'Etudes',
        'Notes professionnelles',
        '#1E88E5'
    ),
    (
        10,
        'Personnel',
        'Notes professionnelles',
        '#d41ee5ff'
    ),
    (
        10,
        'Youcode',
        'Notes professionnelles',
        '#1ee53fff'
    );

select u.id, u.nomComplet, u.nomUtilisateur, r.role
from
    utilisateurs u
    join utilisateurroles ur on u.id = ur.idUtilisateur
    join roles r on ur.idRole = r.id;

select n.*
from
    utilisateurs u
    join themes t on u.id = t.idUtilisateur
    join notes n on t.id = n.idTheme
    where u.id = 10;

select n.* 
from themes t 
where t.idUtilisateur = 10 
join notes n on t.id = n.idTheme;

update notes 
set titre = 'love'
where id = 1;

select * from utilisateurRoles;

insert into utilisateurRoles (idUtilisateur, idRole) values (13,2);