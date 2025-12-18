
CREATE TABLE usuario(
	idUsuario TINYINT unsigned NOT NULL PRIMARY KEY AUTO_INCREMENT,
    nombre varchar(50) NOT NULL,
    correo varchar(70) NOT NULL,
    pw varchar(20) NOT NULL
);

/*INSERCCIÓN DE USUARIOS*/

insert into usuario (nombre, correo, pw) VALUES
('Juan Carlos', 'juancarlos@gmail.com', '1234JuanCarlos'),
('Isa Muñoz', 'isamunoz@fundacionloyola.es','1234Isa'),
('Lucía López', 'lucialopez@gmail.com', '1234Lucia'),
('Miguel Ángel', 'miguelangel@gmail.com','1234MiguelAngel');
