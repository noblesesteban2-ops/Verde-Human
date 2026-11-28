DROP DATABASE IF EXISTS verde_human;
CREATE DATABASE verde_human;
USE verde_human;

 create table ubicacion (
 id_ubicacion smallint unsigned auto_increment primary key,
 nombre varchar (255) not null,
 region enum("Amazonia","Andina","Caribe","Insular","Orinoquia","Pacifico"),
 departamento varchar (250) not null,
 ciudad varchar (255)not null,
 direccion varchar (255)null
 
);

create table tipo_plan (

id_tipo_plan smallint unsigned auto_increment primary key,
nombre varchar (255) not null,
descripcion text not null,
publico_objetivo  enum("niños","adultos","adulto mayor"),
nivel_dificultad enum("bajo","medio","alto")

);

CREATE TABLE usuario (
    id_documento INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    apellido VARCHAR(255) NULL,
    correo VARCHAR(255) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    telefono VARCHAR(20) NULL,
    rol ENUM("cliente","campesino","empleado","administrador") NOT NULL DEFAULT "cliente",
    nivel_estudio ENUM("bachiller_academico","tecnico","tecnologo","profesional","maestria") NULL,
    direccion VARCHAR(255) NULL,
    fecha_nacimiento DATE NULL,
    fecha_registro DATE NULL,
    rh ENUM("positivo","negativo") NULL,
    referencia_laboral VARCHAR(255) NULL,
    referencia_personal VARCHAR(255) NULL,
    usuario_registra INT UNSIGNED NULL,
    CONSTRAINT fk_usuario_registra FOREIGN KEY (usuario_registra) REFERENCES usuario (id_documento)
);

create table plan (
codigo_plan smallint unsigned auto_increment primary key,
descripcion text  not null,
precio  decimal(12,2) not null,  
cupos int unsigned  not null,
estado  enum("disponible","no disponible","reservada"),
disponibilidad boolean not null default true,
observacion varchar (255)  null,
recomendacion varchar (255)  null,
id_documento int unsigned ,
id_tipo_plan  smallint unsigned,
foreign key (id_documento) references usuario (id_documento),
foreign key (id_tipo_plan) references tipo_plan (id_tipo_plan)
);


create table actividad (
 id_actividades  smallint unsigned auto_increment primary key,
 tipo_actividad enum("agricultura","senderismo","dia de campo"),
 nombre  varchar (255) not null,
 duracion  varchar(255) not null,
 descripcion text  not null,
 codigo_plan smallint unsigned  not null,
foreign key (codigo_plan) references plan(codigo_plan)
 
 );




create table reserva (
id_reserva smallint unsigned auto_increment primary key,
cantidad_personas tinyint not null,
fecha_reserva datetime not null ,
valor_total  decimal(12,2) not null,
estado enum ("activo","cancelada"),
observacion varchar (255),
codigo_plan smallint unsigned  not null,
foreign key (codigo_plan) references plan(codigo_plan),
 id_documento int  unsigned,
foreign key (id_documento) references usuario(id_documento)
);

create table Pago (
ID_Pago smallint unsigned auto_increment not null primary key,
fecha date null,
valor decimal(12,2) not null,
Metodo_pago varchar(50) null,
id_reserva  smallint  unsigned ,
foreign key (id_reserva) references reserva (id_reserva)

);

CREATE TABLE tiene(
 id_ubicacion smallint unsigned ,
  codigo_plan smallint unsigned ,
   primary key (id_ubicacion, codigo_plan),
  foreign key (id_ubicacion) references ubicacion (id_ubicacion),
  foreign key (codigo_plan) references plan (codigo_plan)
);





INSERT INTO ubicacion
(id_ubicacion, nombre, region, departamento, ciudad, direccion)
VALUES
(1, 'Finca El Paraíso', 'Andina', 'Cundinamarca', 'La Calera', 'Vereda El Hato Km 3'),
(2, 'Finca Los Pinos', 'Andina', 'Boyacá', 'Villa de Leyva', 'Vereda Monquirá'),
(3, 'Reserva El Encanto', 'Amazonia', 'Amazonas', 'Leticia', 'Vereda San Pedro'),
(4, 'Finca La Esperanza', 'Caribe', 'Magdalena', 'Santa Marta', 'Vereda Minca'),
(5, 'Granja La Pradera', 'Orinoquia', 'Meta', 'Villavicencio', 'Vereda Apiay'),
(6, 'Finca El Amanecer', 'Pacifico', 'Chocó', 'Quibdó', 'Vereda Tutunendo'),
(7, 'Reserva Natural Andina', 'Andina', 'Antioquia', 'Medellín', 'Corregimiento Santa Elena'),
(8, 'Finca El Mirador', 'Caribe', 'Bolívar', 'Cartagena', 'Zona Rural Turbaco'),
(9, 'Granja Verde', 'Andina', 'Santander', 'Bucaramanga', 'Vereda Menzuly'),
(10, 'Finca Los Guaduales', 'Orinoquia', 'Casanare', 'Yopal', 'Vereda La Chaparrera'),
(11, 'Reserva Amazónica', 'Amazonia', 'Caquetá', 'Florencia', 'Vereda El Caraño'),
(12, 'Finca La Montaña', 'Andina', 'Nariño', 'Pasto', 'Vereda Cabrera'),
(13, 'Granja El Roble', 'Andina', 'Caldas', 'Manizales', 'Vereda La Cabaña'),
(14, 'Finca Caribe Verde', 'Caribe', 'Córdoba', 'Montería', 'Vereda El Sabanal'),
(15, 'Reserva Pacífico Azul', 'Pacifico', 'Valle del Cauca', 'Buenaventura', 'Vereda San Cipriano'),
(16, 'Finca La Cascada', 'Andina', 'Quindío', 'Armenia', 'Vereda El Caimo'),
(17, 'Granja Los Naranjos', 'Andina', 'Tolima', 'Ibagué', 'Vereda El Totumo'),
(18, 'Finca Llanera', 'Orinoquia', 'Arauca', 'Arauca', 'Vereda Clarinetero'),
(19, 'Reserva Isla Verde', 'Insular', 'Archipiélago de San Andrés', 'San Andrés', 'San Luis'),
(20, 'Finca El Bosque', 'Amazonia', 'Putumayo', 'Mocoa', 'Vereda Rumiyaco');



INSERT INTO tipo_plan
(id_tipo_plan, nombre, descripcion, publico_objetivo, nivel_dificultad)
VALUES
(1, 'Aventura Campesina', 'Experiencia de agricultura y vida rural.', 'adultos', 'medio'),
(2, 'Pequeños Agricultores', 'Actividades agrícolas diseñadas para niños.', 'niños', 'bajo'),
(3, 'Caminata Natural', 'Recorrido por senderos naturales.', 'adultos', 'medio'),
(4, 'Día de Campo Familiar', 'Jornada recreativa en una finca.', 'adultos', 'bajo'),
(5, 'Experiencia Senior', 'Actividades tranquilas para adultos mayores.', 'adulto mayor', 'bajo'),
(6, 'Senderismo Avanzado', 'Recorrido de alta exigencia física.', 'adultos', 'alto'),
(7, 'Huerta Infantil', 'Aprendizaje sobre cultivo de alimentos.', 'niños', 'bajo'),
(8, 'Café y Montaña', 'Experiencia sobre producción de café.', 'adultos', 'medio'),
(9, 'Naturaleza Amazónica', 'Exploración de ecosistemas amazónicos.', 'adultos', 'alto'),
(10, 'Tradición Campesina', 'Conocimiento de costumbres campesinas.', 'adultos', 'bajo'),
(11, 'Aventura Llanera', 'Experiencia cultural de los Llanos.', 'adultos', 'medio'),
(12, 'Sabores del Campo', 'Preparación de alimentos tradicionales.', 'adultos', 'bajo'),
(13, 'Bosque y Cascada', 'Caminata hacia una cascada natural.', 'adultos', 'alto'),
(14, 'Sembrando Futuro', 'Actividad educativa de agricultura.', 'niños', 'bajo'),
(15, 'Descanso Rural', 'Experiencia tranquila de descanso.', 'adulto mayor', 'bajo'),
(16, 'Exploradores Verdes', 'Exploración de flora y fauna.', 'niños', 'medio'),
(17, 'Ruta del Cacao', 'Conocimiento de la producción del cacao.', 'adultos', 'medio'),
(18, 'Aventura Tropical', 'Actividades en zonas tropicales.', 'adultos', 'alto'),
(19, 'Cultura del Pacífico', 'Experiencia cultural y natural.', 'adultos', 'medio'),
(20, 'Día Rural Especial', 'Experiencia completa de vida campesina.', 'adulto mayor', 'bajo');




INSERT INTO usuario
(id_documento, nombre, apellido, correo, contrasena, telefono, rol,
 nivel_estudio, direccion, fecha_nacimiento, fecha_registro, rh,
 referencia_laboral, referencia_personal, usuario_registra)
VALUES
(100000001, 'Carlos', 'Gómez', 'carlos.gomez@gmail.com', 'Clave123', 3001000001,
 'administrador', 'profesional', 'Bogotá', '1985-03-15', '2026-01-05', 'positivo',
 'Administrador de empresas', 'Persona responsable', NULL),

(100000002, 'Laura', 'Martínez', 'laura.martinez@gmail.com', 'Clave124', 3001000002,
 'empleado', 'tecnico', 'Bogotá', '1990-07-20', '2026-01-06', 'positivo',
 'Técnica administrativa', 'Persona organizada', 100000001),

(100000003, 'Andrés', 'Rodríguez', 'andres.rodriguez@gmail.com', 'Clave125', 3001000003,
 'campesino', 'bachiller_academico', 'La Calera', '1982-11-10', '2026-01-07', 'positivo',
 'Agricultor independiente', 'Persona trabajadora', 100000001),

(100000004, 'María', 'López', 'maria.lopez@gmail.com', 'Clave126', 3001000004,
 'cliente', 'profesional', 'Bogotá', '1995-02-14', '2026-01-08', 'negativo',
 'Ingeniera de sistemas', 'Persona amable', 100000002),

(100000005, 'Juan', 'Hernández', 'juan.hernandez@gmail.com', 'Clave127', 3001000005,
 'campesino', 'tecnico', 'Villa de Leyva', '1980-06-18', '2026-01-09', 'positivo',
 'Técnico agrícola', 'Persona responsable', 100000001),

(100000006, 'Ana', 'Torres', 'ana.torres@gmail.com', 'Clave128', 3001000006,
 'cliente', 'tecnologo', 'Bogotá', '1998-09-22', '2026-01-10', 'positivo',
 'Tecnóloga en turismo', 'Persona sociable', 100000002),

(100000007, 'Pedro', 'Ramírez', 'pedro.ramirez@gmail.com', 'Clave129', 3001000007,
 'campesino', 'bachiller_academico', 'Santa Marta', '1978-04-05', '2026-01-11', 'negativo',
 'Productor agrícola', 'Persona honesta', 100000001),

(100000008, 'Sofía', 'Castro', 'sofia.castro@gmail.com', 'Clave130', 3001000008,
 'cliente', 'profesional', 'Medellín', '1992-12-12', '2026-01-12', 'positivo',
 'Administradora turística', 'Persona responsable', 100000002),

(100000009, 'Miguel', 'Moreno', 'miguel.moreno@gmail.com', 'Clave131', 3001000009,
 'campesino', 'tecnico', 'Villavicencio', '1986-08-30', '2026-01-13', 'positivo',
 'Técnico agropecuario', 'Persona trabajadora', 100000001),

(100000010, 'Valentina', 'Rojas', 'valentina.rojas@gmail.com', 'Clave132', 3001000010,
 'cliente', 'profesional', 'Cali', '1997-05-19', '2026-01-14', 'negativo',
 'Profesional en turismo', 'Persona responsable', 100000002),

(100000011, 'Diego', 'Vargas', 'diego.vargas@gmail.com', 'Clave133', 3001000011,
 'empleado', 'tecnologo', 'Bogotá', '1988-10-25', '2026-01-15', 'positivo',
 'Gestión turística', 'Persona comprometida', 100000001),

(100000012, 'Camila', 'Navarro', 'camila.navarro@gmail.com', 'Clave134', 3001000012,
 'cliente', 'profesional', 'Pasto', '1994-01-17', '2026-01-16', 'positivo',
 'Administradora', 'Persona amable', 100000002),

(100000013, 'Jorge', 'Mendoza', 'jorge.mendoza@gmail.com', 'Clave135', 3001000013,
 'campesino', 'bachiller_academico', 'Yopal', '1975-03-27', '2026-01-17', 'negativo',
 'Ganadero independiente', 'Persona responsable', 100000001),

(100000014, 'Daniela', 'Suárez', 'daniela.suarez@gmail.com', 'Clave136', 3001000014,
 'cliente', 'tecnico', 'Bucaramanga', '1999-07-07', '2026-01-18', 'positivo',
 'Técnica en turismo', 'Persona alegre', 100000002),

(100000015, 'Felipe', 'Cárdenas', 'felipe.cardenas@gmail.com', 'Clave137', 3001000015,
 'empleado', 'profesional', 'Bogotá', '1989-11-21', '2026-01-19', 'positivo',
 'Profesional administrativo', 'Persona organizada', 100000001),

(100000016, 'Natalia', 'Peña', 'natalia.pena@gmail.com', 'Clave138', 3001000016,
 'cliente', 'profesional', 'Armenia', '1996-06-03', '2026-01-20', 'negativo',
 'Diseñadora', 'Persona creativa', 100000002),

(100000017, 'Ricardo', 'Salazar', 'ricardo.salazar@gmail.com', 'Clave139', 3001000017,
 'campesino', 'tecnico', 'Mocoa', '1983-02-09', '2026-01-21', 'positivo',
 'Técnico agrícola', 'Persona trabajadora', 100000001),

(100000018, 'Paula', 'Herrera', 'paula.herrera@gmail.com', 'Clave140', 3001000018,
 'cliente', 'maestria', 'Medellín', '1991-09-15', '2026-01-22', 'positivo',
 'Investigadora', 'Persona responsable', 100000002),

(100000019, 'Sebastián', 'Vega', 'sebastian.vega@gmail.com', 'Clave141', 3001000019,
 'empleado', 'tecnologo', 'Bogotá', '1993-04-28', '2026-01-23', 'negativo',
 'Tecnólogo administrativo', 'Persona comprometida', 100000001),

(100000020, 'Juliana', 'Pardo', 'juliana.pardo@gmail.com', 'Clave142', 3001000020,
 'cliente', 'profesional', 'Cartagena', '1997-12-01', '2026-01-24', 'positivo',
 'Profesional en turismo', 'Persona sociable', 100000002);



INSERT INTO plan
(codigo_plan, descripcion, precio, cupos, estado, disponibilidad,
 observacion, recomendacion, id_documento, id_tipo_plan)
VALUES
(1, 'Experiencia de agricultura tradicional.', 85000, 15, 'disponible', TRUE,
 'Llevar ropa cómoda', 'Usar bloqueador solar', 100000003, 1),

(2, 'Actividad agrícola para niños.', 60000, 12, 'disponible', TRUE,
 'Actividad supervisada', 'Llevar gorra', 100000005, 2),

(3, 'Caminata por senderos naturales.', 90000, 10, 'disponible', TRUE,
 'Sendero con pendientes', 'Llevar hidratación', 100000003, 3),

(4, 'Día completo de actividades campesinas.', 120000, 20, 'disponible', TRUE,
 'Incluye almuerzo', 'Llevar ropa cómoda', 100000005, 4),

(5, 'Actividad tranquila para adultos mayores.', 70000, 15, 'disponible', TRUE,
 'Recorrido tranquilo', 'Usar zapatos cómodos', 100000007, 5),

(6, 'Senderismo de alta dificultad.', 150000, 8, 'disponible', TRUE,
 'Exigencia física alta', 'Llevar suficiente agua', 100000009, 6),

(7, 'Taller de huerta para niños.', 55000, 15, 'disponible', TRUE,
 'Material incluido', 'Usar ropa que pueda ensuciarse', 100000003, 7),

(8, 'Experiencia de producción de café.', 110000, 12, 'disponible', TRUE,
 'Incluye degustación', 'Llevar zapatos cómodos', 100000005, 8),

(9, 'Exploración de la Amazonía.', 180000, 10, 'disponible', TRUE,
 'Recorrido guiado', 'Llevar repelente', 100000017, 9),

(10, 'Conocimiento de tradiciones campesinas.', 95000, 20, 'disponible', TRUE,
 'Incluye actividades culturales', 'Llevar cámara', 100000007, 10),

(11, 'Experiencia cultural llanera.', 130000, 15, 'disponible', TRUE,
 'Incluye actividad ecuestre', 'Llevar ropa cómoda', 100000009, 11),

(12, 'Preparación de alimentos tradicionales.', 100000, 12, 'disponible', TRUE,
 'Incluye ingredientes', 'Llevar delantal', 100000003, 12),

(13, 'Caminata hacia cascada natural.', 140000, 8, 'disponible', TRUE,
 'Ruta de alta dificultad', 'Llevar hidratación', 100000017, 13),

(14, 'Actividad educativa de siembra.', 60000, 15, 'disponible', TRUE,
 'Actividad para niños', 'Llevar ropa cómoda', 100000005, 14),

(15, 'Jornada de descanso rural.', 75000, 15, 'disponible', TRUE,
 'Ambiente tranquilo', 'Llevar protector solar', 100000007, 15),

(16, 'Exploración de flora y fauna.', 80000, 12, 'disponible', TRUE,
 'Recorrido acompañado', 'Llevar binoculares', 100000003, 16),

(17, 'Experiencia de producción de cacao.', 105000, 12, 'disponible', TRUE,
 'Incluye degustación', 'Llevar ropa cómoda', 100000005, 17),

(18, 'Aventura en zona tropical.', 160000, 10, 'disponible', TRUE,
 'Actividad exigente', 'Llevar repelente', 100000017, 18),

(19, 'Experiencia cultural del Pacífico.', 125000, 15, 'disponible', TRUE,
 'Incluye actividad cultural', 'Llevar ropa cómoda', 100000007, 19),

(20, 'Día completo de experiencia rural.', 115000, 18, 'disponible', TRUE,
 'Incluye alimentación', 'Llevar bloqueador', 100000009, 20);



INSERT INTO actividad
(id_actividades, tipo_actividad, nombre, duracion, descripcion, codigo_plan)
VALUES
(1, 'agricultura', 'Siembra de hortalizas', '02:00:00',
 'Actividad práctica de siembra de hortalizas.', 1),

(2, 'agricultura', 'Huerta infantil', '01:30:00',
 'Los niños aprenden a sembrar alimentos.', 2),

(3, 'senderismo', 'Caminata ecológica', '03:00:00',
 'Recorrido por senderos naturales.', 3),

(4, 'dia de campo', 'Día campesino', '06:00:00',
 'Jornada completa de actividades rurales.', 4),

(5, 'dia de campo', 'Descanso rural', '04:00:00',
 'Actividades tranquilas en la finca.', 5),

(6, 'senderismo', 'Ruta de montaña', '04:00:00',
 'Recorrido de alta dificultad por montaña.', 6),

(7, 'agricultura', 'Taller de huerta', '02:00:00',
 'Taller práctico sobre plantas y cultivos.', 7),

(8, 'agricultura', 'Cosecha de café', '03:00:00',
 'Aprendizaje sobre la recolección del café.', 8),

(9, 'senderismo', 'Exploración amazónica', '05:00:00',
 'Recorrido guiado por la selva amazónica.', 9),

(10, 'dia de campo', 'Tradición campesina', '05:00:00',
 'Experiencia sobre costumbres campesinas.', 10),

(11, 'dia de campo', 'Cultura llanera', '05:00:00',
 'Experiencia cultural de los Llanos.', 11),

(12, 'agricultura', 'Cocina campesina', '03:00:00',
 'Preparación de platos tradicionales.', 12),

(13, 'senderismo', 'Ruta de la cascada', '04:30:00',
 'Caminata hasta una cascada natural.', 13),

(14, 'agricultura', 'Sembrando futuro', '01:30:00',
 'Actividad educativa sobre agricultura.', 14),

(15, 'dia de campo', 'Día de descanso', '04:00:00',
 'Jornada tranquila en ambiente rural.', 15),

(16, 'senderismo', 'Exploradores verdes', '02:30:00',
 'Exploración de flora y fauna.', 16),

(17, 'agricultura', 'Ruta del cacao', '03:00:00',
 'Proceso de cultivo y producción del cacao.', 17),

(18, 'senderismo', 'Aventura tropical', '04:00:00',
 'Recorrido por una zona tropical.', 18),

(19, 'dia de campo', 'Cultura del Pacífico', '05:00:00',
 'Actividad cultural y gastronómica.', 19),

(20, 'agricultura', 'Experiencia rural', '04:00:00',
 'Jornada de actividades agrícolas.', 20);



INSERT INTO reserva
(id_reserva, cantidad_personas, fecha_reserva, valor_total, estado,
 observacion, codigo_plan, id_documento)
VALUES

(1, 2, '2026-02-05 09:00:00', 170000, 'activo',
 'Reserva para dos personas', 1, 100000004),

(2, 3, '2026-02-08 10:00:00', 180000, 'activo',
 'Grupo familiar', 2, 100000006),

(3, 4, '2026-02-12 08:00:00', 360000, 'activo',
 'Grupo de amigos', 3, 100000008),

(4, 5, '2026-02-15 09:00:00', 600000, 'activo',
 'Familia de cinco personas', 4, 100000010),

(5, 2, '2026-02-18 10:00:00', 140000, 'activo',
 'Adultos mayores', 5, 100000012),

(6, 2, '2026-02-20 07:00:00', 300000, 'activo',
 'Senderismo avanzado', 6, 100000014),

(7, 4, '2026-02-22 09:00:00', 220000, 'activo',
 'Actividad infantil', 7, 100000016),

(8, 3, '2026-02-25 08:00:00', 330000, 'activo',
 'Experiencia de café', 8, 100000018),

(9, 2, '2026-03-01 07:00:00', 360000, 'activo',
 'Exploración amazónica', 9, 100000020),

(10, 6, '2026-03-04 09:00:00', 570000, 'activo',
 'Grupo familiar', 10, 100000004),

(11, 4, '2026-03-08 10:00:00', 520000, 'activo',
 'Grupo de visitantes', 11, 100000006),

(12, 3, '2026-03-10 09:00:00', 300000, 'activo',
 'Actividad gastronómica', 12, 100000008),

(13, 2, '2026-03-12 07:00:00', 280000, 'activo',
 'Caminata de montaña', 13, 100000010),

(14, 5, '2026-03-15 10:00:00', 300000, 'activo',
 'Actividad educativa', 14, 100000012),

(15, 2, '2026-03-18 09:00:00', 150000, 'activo',
 'Día tranquilo', 15, 100000014),

(16, 4, '2026-03-20 08:00:00', 320000, 'activo',
 'Exploración de naturaleza', 16, 100000016),

(17, 3, '2026-03-22 09:00:00', 315000, 'activo',
 'Ruta del cacao', 17, 100000018),

(18, 2, '2026-03-25 07:00:00', 320000, 'activo',
 'Aventura tropical', 18, 100000020),

(19, 5, '2026-03-28 10:00:00', 625000, 'activo',
 'Experiencia cultural', 19, 100000004),

(20, 3, '2026-03-30 09:00:00', 345000, 'cancelada',
 'Reserva cancelada por el cliente', 20, 100000006);
 
 




INSERT INTO Pago
(ID_Pago, fecha, valor, Metodo_pago, id_reserva)
VALUES
(1, '2026-02-01', 170000, 'tarjeta', 1),
(2, '2026-02-04', 180000, 'efectivo', 2),
(3, '2026-02-10', 360000, 'transferencia', 3),
(4, '2026-02-13', 600000, 'tarjeta', 4),
(5, '2026-02-16', 140000, 'efectivo', 5),
(6, '2026-02-18', 300000, 'transferencia', 6),
(7, '2026-02-20', 220000, 'tarjeta', 7),
(8, '2026-02-23', 330000, 'transferencia', 8),
(9, '2026-02-27', 360000, 'tarjeta', 9),
(10, '2026-03-01', 570000, 'efectivo', 10),
(11, '2026-03-05', 520000, 'transferencia', 11),
(12, '2026-03-07', 300000, 'tarjeta', 12),
(13, '2026-03-10', 280000, 'transferencia', 13),
(14, '2026-03-13', 300000, 'efectivo', 14),
(15, '2026-03-16', 150000, 'tarjeta', 15),
(16, '2026-03-18', 320000, 'transferencia', 16),
(17, '2026-03-20', 315000, 'tarjeta', 17),
(18, '2026-03-23', 320000, 'efectivo', 18),
(19, '2026-03-26', 625000, 'transferencia', 19),
(20, '2026-03-28', 345000, 'tarjeta', 20);




INSERT INTO tiene
(id_ubicacion, codigo_plan)
VALUES
(1, 1),
(2, 2),
(3, 3),
(4, 4),
(5, 5),
(6, 6),
(7, 7),
(8, 8),
(9, 9),
(10, 10),
(11, 11),
(12, 12),
(13, 13),
(14, 14),
(15, 15),
(16, 16),
(17, 17),
(18, 18),
(19, 19),
(20, 20);


DELIMITER //



CREATE TRIGGER trg_validar_cupos_antes_reserva
BEFORE INSERT ON reserva
FOR EACH ROW
BEGIN
    DECLARE cupos_disponibles INT;

    -- Obtener cupos actuales del plan
    SELECT cupos INTO cupos_disponibles
    FROM plan
    WHERE codigo_plan = NEW.codigo_plan;

    -- Verificar si la cantidad de personas supera la disponibilidad
    IF NEW.cantidad_personas > cupos_disponibles THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Error: No hay suficientes cupos disponibles para este plan.';
    END IF;
END //



CREATE TRIGGER trg_actualizar_cupos_despues_reserva
AFTER INSERT ON reserva
FOR EACH ROW
BEGIN
    -- Solo restamos si la reserva no entra directamente como cancelada
    IF NEW.estado != 'cancelada' THEN
        UPDATE plan
        SET cupos = cupos - NEW.cantidad_personas
        WHERE codigo_plan = NEW.codigo_plan;
    END IF;
END //



CREATE TRIGGER trg_devolver_cupos_cancelacion
AFTER UPDATE ON reserva
FOR EACH ROW
BEGIN
    -- Si la reserva pasa de 'activo' a 'cancelada', devolvemos cupos
    IF OLD.estado = 'activo' AND NEW.estado = 'cancelada' THEN
        UPDATE plan
        SET cupos = cupos + NEW.cantidad_personas
        WHERE codigo_plan = NEW.codigo_plan;
    
    -- Si la reserva estaba 'cancelada' y vuelve a 'activo', los volvemos a descontar
    ELSEIF OLD.estado = 'cancelada' AND NEW.estado = 'activo' THEN
        UPDATE plan
        SET cupos = cupos - NEW.cantidad_personas
        WHERE codigo_plan = NEW.codigo_plan;
    END IF;
END //



CREATE TRIGGER trg_actualizar_estado_plan
BEFORE UPDATE ON plan
FOR EACH ROW
BEGIN
    IF NEW.cupos <= 0 THEN
        SET NEW.cupos = 0;
        SET NEW.estado = 'no disponible';
        SET NEW.disponibilidad = FALSE;
    END IF;
END //

DELIMITER ;







CREATE VIEW vista_planes_completos AS
SELECT
    p.codigo_plan,
    tp.nombre AS tipo_plan,
    tp.publico_objetivo,
    tp.nivel_dificultad,
    p.descripcion,
    p.precio,
    p.cupos,
    p.estado,
    p.disponibilidad,
    p.observacion,
    p.recomendacion,
    u.id_documento AS documento_campesino,
    CONCAT(u.nombre, ' ', u.apellido) AS campesino
FROM plan p
INNER JOIN tipo_plan tp
    ON p.id_tipo_plan = tp.id_tipo_plan
LEFT JOIN usuario u
    ON p.id_documento = u.id_documento;


 SELECT * FROM vista_planes_completos;
 
CREATE VIEW vista_planes_ubicacion AS
SELECT
    p.codigo_plan,
    tp.nombre AS tipo_plan,
    tp.nivel_dificultad,
    tp.publico_objetivo,
    p.descripcion AS descripcion_plan,
    p.precio,
    p.cupos,
    p.estado,
    p.disponibilidad,
    u.nombre AS ubicacion,
    u.region,
    u.departamento,
    u.ciudad,
    u.direccion
FROM plan p
INNER JOIN tipo_plan tp
    ON p.id_tipo_plan = tp.id_tipo_plan
INNER JOIN tiene t
    ON p.codigo_plan = t.codigo_plan
INNER JOIN ubicacion u
    ON t.id_ubicacion = u.id_ubicacion;


SELECT * 
FROM vista_planes_ubicacion;

CREATE VIEW vista_actividades_plan AS
SELECT
    p.codigo_plan,
    tp.nombre AS tipo_plan,
    a.id_actividades,
    a.tipo_actividad,
    a.nombre AS actividad,
    a.duracion,
    a.descripcion
FROM actividad a
INNER JOIN plan p
    ON a.codigo_plan = p.codigo_plan
INNER JOIN tipo_plan tp
    ON p.id_tipo_plan = tp.id_tipo_plan;

SELECT * FROM vista_actividades_plan;

CREATE VIEW vista_reservas AS
SELECT
    r.id_reserva,
    r.fecha_reserva,
    r.cantidad_personas,
    r.valor_total,
    r.estado,
    r.observacion,

    u.id_documento,
    CONCAT(u.nombre, ' ', u.apellido) AS cliente,
    u.correo,
    u.telefono,

    p.codigo_plan,
    tp.nombre AS tipo_plan,
    p.precio

FROM reserva r
LEFT JOIN usuario u
    ON r.id_documento = u.id_documento
INNER JOIN plan p
    ON r.codigo_plan = p.codigo_plan
INNER JOIN tipo_plan tp
    ON p.id_tipo_plan = tp.id_tipo_plan;

SELECT * FROM vista_reservas;

CREATE OR REPLACE VIEW vista_reservas_pagos AS
SELECT
    r.id_reserva,
    r.fecha_reserva,
    r.cantidad_personas,
    r.valor_total,
    r.estado AS estado_reserva,

    COALESCE(SUM(p.valor), 0) AS total_pagado,

    CASE
        WHEN COALESCE(SUM(p.valor), 0) = 0 THEN 'Pendiente'
        WHEN COALESCE(SUM(p.valor), 0) >= r.valor_total THEN 'Pagado'
        ELSE 'Pago parcial'
    END AS estado_pago

FROM reserva r
LEFT JOIN Pago p
    ON r.id_reserva = p.id_reserva
GROUP BY 
    r.id_reserva,
    r.fecha_reserva,
    r.cantidad_personas,
    r.valor_total,
    r.estado;

SELECT * FROM vista_reservas_pagos;

CREATE OR REPLACE VIEW vista_ingresos_planes AS
SELECT
    p.codigo_plan,
    tp.nombre AS tipo_plan,
    COUNT(DISTINCT r.id_reserva) AS cantidad_reservas,
    COALESCE(SUM(r.cantidad_personas), 0) AS personas_reservadas,
    COALESCE(SUM(pg.valor), 0) AS dinero_recaudado
FROM plan p
INNER JOIN tipo_plan tp
    ON p.id_tipo_plan = tp.id_tipo_plan
LEFT JOIN reserva r
    ON p.codigo_plan = r.codigo_plan
    AND r.estado = 'activo'
LEFT JOIN Pago pg
    ON r.id_reserva = pg.id_reserva
GROUP BY
    p.codigo_plan,
    tp.nombre;
SELECT * FROM vista_ingresos_planes;

CREATE VIEW vista_clientes AS
SELECT
    id_documento,
    nombre,
    apellido,
    correo,
    telefono,
    nivel_estudio,
    direccion,
    fecha_nacimiento,
    fecha_registro,
    rh
FROM usuario
WHERE rol = 'cliente';

SELECT * FROM vista_clientes;


CREATE VIEW vista_campesinos AS
SELECT
    id_documento,
    CONCAT(nombre, ' ', apellido) AS campesino,
    correo,
    telefono,
    nivel_estudio,
    direccion,
    referencia_laboral,
    referencia_personal
FROM usuario
WHERE rol = 'campesino';

SELECT * FROM vista_campesinos;

CREATE VIEW vista_disponibilidad_planes AS
SELECT
    p.codigo_plan,
    tp.nombre AS plan,
    tp.nivel_dificultad,
    tp.publico_objetivo,
    p.precio,
    p.cupos,
    
    CASE
        WHEN p.cupos = 0 THEN 'Sin cupos'
        WHEN p.cupos <= 5 THEN 'Pocos cupos'
        ELSE 'Disponible'
    END AS disponibilidad_texto

FROM plan p
INNER JOIN tipo_plan tp
    ON p.id_tipo_plan = tp.id_tipo_plan;

SELECT * FROM vista_disponibilidad_planes;

CREATE VIEW vista_ubicaciones_planes AS
SELECT
    u.id_ubicacion,
    u.nombre AS ubicacion,
    u.region,
    u.departamento,
    u.ciudad,
    u.direccion,
    p.codigo_plan,
    tp.nombre AS plan,
    p.precio,
    p.cupos,
    p.estado
FROM ubicacion u
INNER JOIN tiene t
    ON u.id_ubicacion = t.id_ubicacion
INNER JOIN plan p
    ON t.codigo_plan = p.codigo_plan
INNER JOIN tipo_plan tp
    ON p.id_tipo_plan = tp.id_tipo_plan;

SELECT * FROM vista_ubicaciones_planes;






