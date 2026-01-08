create table usuarios(
id tinyint PRIMARY KEY,
usuario varchar(100),
correo varchar(100),
contrasenia varchar(100)
);

create table juegos(
id tinyint PRIMARY KEY,
nombre varchar(100),
descripcion varchar(100),
tipo varchar(100)
);

INSERT INTO juegos (id, nombre, descripcion, tipo) VALUES
(1, 'Space Invaders', 'Defiende la tierra de la invasion alienigena', 'Arcade'),
(2, 'Tetris', 'Organiza los bloques y completa lineas', 'Puzzle'),
(3, 'Pac-Man', 'Come todos los puntos y evita a los fantasmas', 'Arcade'),
(4, 'Snake', 'Come manzanas y crece sin chocar contigo mismo', 'Arcade'),
(5, 'Ajedrez', 'Juego de estrategia clasico', 'Estrategia'),
(6, 'Buscaminas', 'Despeja el campo minado sin detonar ninguna mina', 'Puzzle'),
(7, 'Solitario', 'Juego de cartas clasico para un jugador', 'Cartas'),
(8, 'Sudoku', 'Completa la cuadricula con numeros del 1 al 9', 'Puzzle'),
(9, 'Pong', 'El clasico juego de tenis de mesa', 'Arcade'),
(10, 'Arkanoid', 'Rompe los ladrillos con la pelota', 'Arcade'),
(11, 'Damas', 'Captura las fichas de tu oponente', 'Estrategia'),
(12, 'Conecta 4', 'Alinea 4 fichas de tu color', 'Estrategia'),
(13, 'Simon Dice', 'Memoriza y repite la secuencia de colores', 'Puzzle'),
(14, 'Carreras Pixel', 'Llega a la meta antes que tus oponentes', 'Carreras'),
(15, 'Laberinto', 'Encuentra la salida en el menor tiempo posible', 'Puzzle'),
(16, 'Flappy Bird', 'Vuela entre las tuberias sin chocar', 'Arcade'),
(17, '2048', 'Une los numeros para llegar a 2048', 'Puzzle'),
(18, 'Blackjack', 'Consigue 21 puntos sin pasarte', 'Cartas'),
(19, 'Memory', 'Encuentra todas las parejas de cartas', 'Puzzle'),
(20, 'Tres en Raya', 'Alinea 3 simbolos para ganar', 'Estrategia');


INSERT INTO usuarios (id, usuario, correo, contrasenia) VALUES
(1, 'admin', 'admin@test.com', '1234'),
(2, 'victor', 'victor@test.com', '1234'),
(3, 'prueba', 'prueba@test.com', '1234'),
(4, 'invitado', 'invitado@test.com', '0000'),
(5, 'dev', 'dev@test.com', 'admin');