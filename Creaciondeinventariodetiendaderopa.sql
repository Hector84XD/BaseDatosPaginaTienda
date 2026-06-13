Create table Usuarios (
Id_usuario int identity (1,1) primary key,
Nombre varchar (100),
Apellido varchar (100),
Teléfono int);

Create table Artículos (
Id_artículo int identity(1,1) primary key,
Tipo varchar (100))

create table Productos (
Id_producto int identity (1,1) primary key,
Id_artículo_FK int,
Id_usuario_FK int,
Talla varchar (100),
Precio money,
Marca varchar (100),
Foreign key (Id_artículo_FK) references Artículos (Id_artículo),
Foreign key (Id_usuario_FK) references Usuarios (Id_usuario));

Insert into Artículos (Id_artículo, Tipo) values
(1,'Camisas'),
(2,'Playeras'),
(3,'Pantalones'),
(4,'Calcetas'),
(5,'Gorras');
Select * from Artículos

insert into Productos (Id_artículo_FK,Id_usuario_FK, Talla, Precio, Marca) values
(1,1,'Mediana',420,'Aldo Conti'),
(1,1,'Grande',450,'Aldo Conti'),
(1,1,'Chica',400,'Hollister California'),
(2,1,'Chica',250,'Demon Night'),
(2,1,'Mediana',270,'Viatran'),
(3,1,'Mediana',350,'Simply Basic'),
(3,1,'Grande',410,'Timberland'),
(3,1,'Mediana',360,'Levi´s'),
(4,1,'Unitalla',60,'Wilson'),
(4,1,'Unitalla',120,'Puma'),
(4,1,'Unitalla',80,'Nike'),
(5,1,'Unitalla',270,'New Era'),
(5,1,'Unitalla',180,'bnd');

Select * from Productos
