USE developer_learning_survey;

-- =========================================================
-- SAMPLE DATA: survey_responses
-- =========================================================

INSERT INTO survey_responses (
  id,
  full_name,
  email,
  experience_years,
  current_level,
  learning_goal_id,
  comments,
  created_at
) VALUES
(1, 'Ana Martínez', 'ana.martinez@example.com', 1, 'beginner', 14, 'I want to build a strong frontend portfolio and become more confident with real projects.', '2024-01-12 10:15:00'),
(2, 'Carlos Rivera', 'carlos.rivera@example.com', 4, 'intermediate', 1, 'I am focusing on full stack development and trying to become job ready this year.', '2024-01-15 14:20:00'),
(3, 'Lucía Gómez', 'lucia.gomez@example.com', 0, 'beginner', 3, 'I am just starting and want to build small personal projects to practice consistently.', '2024-01-18 09:40:00'),
(4, 'David Fernández', 'david.fernandez@example.com', 6, 'advanced', 15, 'I want to work on production-level applications and improve my backend architecture decisions.', '2024-01-20 18:05:00'),
(5, 'María López', 'maria.lopez@example.com', 2, 'beginner', 4, 'I am changing careers and web development feels like a realistic path for me.', '2024-01-24 11:10:00'),
(6, 'Jorge Pérez', 'jorge.perez@example.com', 3, 'intermediate', 6, 'My goal is to understand both frontend and backend so I can build complete applications.', '2024-01-28 13:35:00'),
(7, 'Sofía Castillo', 'sofia.castillo@example.com', 1, 'beginner', 7, 'I enjoy designing interfaces and want to get much better at frontend fundamentals.', '2024-02-01 16:50:00'),
(8, 'Miguel Torres', 'miguel.torres@example.com', 5, 'intermediate', 8, 'I already know some frontend but I need stronger backend knowledge and API design practice.', '2024-02-05 08:25:00'),
(9, 'Paula Herrera', 'paula.herrera@example.com', 2, 'beginner', 13, 'This started as a hobby but I am becoming more serious about it and enjoying the process.', '2024-02-09 19:15:00'),
(10, 'Andrés Navarro', 'andres.navarro@example.com', 7, 'advanced', 11, 'I am preparing for technical interviews and want to become more confident with data structures and system design basics.', '2024-02-12 10:45:00'),
(11, 'Valentina Ruiz', 'valentina.ruiz@example.com', 1, 'beginner', 10, 'I want to improve my programming logic and problem solving step by step.', '2024-02-16 15:00:00'),
(12, 'Daniel Ortega', 'daniel.ortega@example.com', 8, 'advanced', 5, 'I am interested in freelance work and want to improve delivery quality and client-ready solutions.', '2024-02-20 09:10:00'),
(13, 'Camila Santos', 'camila.santos@example.com', 3, 'intermediate', 14, 'Building a portfolio is my current priority because I want stronger proof of my skills.', '2024-02-24 17:30:00'),
(14, 'Fernando Vega', 'fernando.vega@example.com', 4, 'intermediate', 2, 'I already work with code a bit, but I want to improve my current web skills professionally.', '2024-02-27 12:00:00'),
(15, 'Isabela Morales', 'isabela.morales@example.com', 0, 'beginner', 12, 'I do not want to become a developer yet, but I want enough knowledge to collaborate better with technical teams.', '2024-03-03 11:50:00'),
(16, 'Ricardo Salas', 'ricardo.salas@example.com', 9, 'advanced', 9, 'My dream is to create a digital product and eventually launch a startup.', '2024-03-07 14:40:00'),
(17, 'Gabriela Núñez', 'gabriela.nunez@example.com', 2, 'beginner', 3, 'I learn best by building projects and fixing real mistakes.', '2024-03-10 09:30:00'),
(18, 'Tomás Rojas', 'tomas.rojas@example.com', 5, 'intermediate', 1, 'I want to transition into a developer role and I am focusing on portfolio and backend skills.', '2024-03-14 18:25:00'),
(19, 'Elena Castro', 'elena.castro@example.com', 6, 'advanced', 15, 'I want to gain more exposure to real systems, code quality, and scalable app structures.', '2024-03-18 13:20:00'),
(20, 'Hugo Medina', 'hugo.medina@example.com', 1, 'beginner', 6, 'I want to learn enough frontend and backend to create complete projects on my own.', '2024-03-22 16:35:00'),
(21, 'Natalia Romero', 'natalia.romero@example.com', 3, 'intermediate', 14, 'A polished portfolio with good UX and backend depth is my current objective.', '2024-03-26 10:10:00'),
(22, 'Iván Delgado', 'ivan.delgado@example.com', 4, 'intermediate', 8, 'I want to get better at APIs, authentication, and server-side architecture.', '2024-03-29 15:45:00'),
(23, 'Claudia Jiménez', 'claudia.jimenez@example.com', 2, 'beginner', 7, 'I am more interested in UI work, accessibility, and responsive design.', '2024-04-02 09:05:00'),
(24, 'Álvaro Pineda', 'alvaro.pineda@example.com', 7, 'advanced', 2, 'I want to sharpen my existing skills and improve engineering quality in my side projects.', '2024-04-06 17:15:00'),
(25, 'Patricia León', 'patricia.leon@example.com', 1, 'beginner', 4, 'I am coming from a different industry and this is my first serious technical learning path.', '2024-04-10 12:30:00'),
(26, 'Samuel Cortés', 'samuel.cortes@example.com', 5, 'intermediate', 5, 'Freelancing interests me because I like the flexibility and direct client impact.', '2024-04-14 14:10:00'),
(27, 'Laura Ibarra', 'laura.ibarra@example.com', 3, 'intermediate', 10, 'I want to solve algorithmic problems more confidently and understand logic more deeply.', '2024-04-18 08:45:00'),
(28, 'Diego Molina', 'diego.molina@example.com', 0, 'beginner', 13, 'This is mostly for fun right now, but I am surprised by how much I am enjoying it.', '2024-04-22 19:00:00'),
(29, 'Mónica Cabrera', 'monica.cabrera@example.com', 6, 'advanced', 11, 'I am working through interview prep and trying to fill in backend gaps.', '2024-04-26 11:35:00'),
(30, 'Esteban Fuentes', 'esteban.fuentes@example.com', 4, 'intermediate', 6, 'I want to become comfortable building full stack apps with authentication and databases.', '2024-04-30 16:20:00');

-- =========================================================
-- SAMPLE DATA: response_technologies
-- =========================================================

INSERT INTO response_technologies (response_id, technology_id) VALUES
-- 1 Ana Martínez
(1, 1), (1, 2), (1, 3), (1, 5), (1, 32), (1, 33),

-- 2 Carlos Rivera
(2, 3), (2, 5), (2, 8), (2, 9), (2, 10), (2, 21), (2, 22), (2, 29), (2, 31),

-- 3 Lucía Gómez
(3, 1), (3, 2), (3, 3), (3, 27), (3, 28), (3, 32),

-- 4 David Fernández
(4, 9), (4, 10), (4, 11), (4, 12), (4, 21), (4, 22), (4, 29), (4, 31), (4, 37),

-- 5 María López
(5, 1), (5, 2), (5, 3), (5, 11), (5, 27), (5, 32),

-- 6 Jorge Pérez
(6, 3), (6, 5), (6, 9), (6, 10), (6, 11), (6, 21), (6, 29),

-- 7 Sofía Castillo
(7, 1), (7, 2), (7, 3), (7, 5), (7, 32), (7, 33), (7, 41),

-- 8 Miguel Torres
(8, 3), (8, 8), (8, 9), (8, 10), (8, 29), (8, 31), (8, 22), (8, 23),

-- 9 Paula Herrera
(9, 1), (9, 2), (9, 3), (9, 27), (9, 28), (9, 41),

-- 10 Andrés Navarro
(10, 3), (10, 4), (10, 9), (10, 21), (10, 29), (10, 34), (10, 35),

-- 11 Valentina Ruiz
(11, 1), (11, 2), (11, 3), (11, 27), (11, 29), (11, 33),

-- 12 Daniel Ortega
(12, 11), (12, 12), (12, 21), (12, 22), (12, 27), (12, 28), (12, 29), (12, 31),

-- 13 Camila Santos
(13, 1), (13, 2), (13, 3), (13, 5), (13, 8), (13, 27), (13, 28), (13, 32),

-- 14 Fernando Vega
(14, 3), (14, 4), (14, 5), (14, 9), (14, 29), (14, 34), (14, 45),

-- 15 Isabela Morales
(15, 1), (15, 2), (15, 3), (15, 27), (15, 28), (15, 33),

-- 16 Ricardo Salas
(16, 3), (16, 5), (16, 8), (16, 9), (16, 21), (16, 23), (16, 29), (16, 37), (16, 40),

-- 17 Gabriela Núñez
(17, 1), (17, 2), (17, 3), (17, 5), (17, 27), (17, 32),

-- 18 Tomás Rojas
(18, 3), (18, 9), (18, 10), (18, 21), (18, 22), (18, 29), (18, 31),

-- 19 Elena Castro
(19, 9), (19, 10), (19, 11), (19, 12), (19, 21), (19, 22), (19, 23), (19, 29), (19, 37),

-- 20 Hugo Medina
(20, 1), (20, 2), (20, 3), (20, 9), (20, 11), (20, 21), (20, 29),

-- 21 Natalia Romero
(21, 1), (21, 2), (21, 3), (21, 5), (21, 8), (21, 32), (21, 33), (21, 45),

-- 22 Iván Delgado
(22, 9), (22, 10), (22, 21), (22, 22), (22, 23), (22, 29), (22, 31), (22, 37),

-- 23 Claudia Jiménez
(23, 1), (23, 2), (23, 3), (23, 32), (23, 33), (23, 41), (23, 43),

-- 24 Álvaro Pineda
(24, 3), (24, 4), (24, 5), (24, 8), (24, 9), (24, 34), (24, 45),

-- 25 Patricia León
(25, 1), (25, 2), (25, 3), (25, 11), (25, 27), (25, 32),

-- 26 Samuel Cortés
(26, 11), (26, 12), (26, 21), (26, 22), (26, 27), (26, 28), (26, 29), (26, 31),

-- 27 Laura Ibarra
(27, 3), (27, 4), (27, 21), (27, 29), (27, 34), (27, 35), (27, 45),

-- 28 Diego Molina
(28, 1), (28, 2), (28, 3), (28, 27), (28, 28), (28, 41),

-- 29 Mónica Cabrera
(29, 3), (29, 9), (29, 10), (29, 21), (29, 29), (29, 31), (29, 34),

-- 30 Esteban Fuentes
(30, 3), (30, 5), (30, 9), (30, 10), (30, 11), (30, 21), (30, 22), (30, 29), (30, 31);