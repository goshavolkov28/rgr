SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS variant_03
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE variant_03;

CREATE TABLE IF NOT EXISTS news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(120) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    club VARCHAR(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(191) NOT NULL,
    address VARCHAR(255) NOT NULL,
    working_hours VARCHAR(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    email VARCHAR(191) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY users_email_unique (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO news (id, title, content, created_at, club) VALUES
(1, 'Выставка «Свет и тени» открылась в фотостудии', 'Студенты показали экспозицию из сорока снимков, снятых на плёнку и в цифре за один месяц.', '2026-10-02 10:00:00', 'Фото'),
(2, 'Две школы фотографии: плёнка против цифры', 'В мастерской кружка разбирали плёночную зернистость и настройки современных камер.', '2026-10-06 11:00:00', 'Фото'),
(3, 'Проверка вывода <b>Тест</b> в шаблонах', 'Учебный пример: теги <b>Тест</b> и <i>курсив</i> должны выводиться обычным текстом, а не разметкой.', '2026-10-09 12:00:00', 'Фото'),
(4, 'Ночная съёмка городских огней', 'Кружок выехал на вечернюю съёмку перекрёстка и снял серию кадров с длинной выдержкой.', '2026-10-18 09:30:00', 'Фото'),
(5, 'Премьера спектакля «Тихий вечер»', 'Театральный кружок показал первый показ новой постановки по пьесе из школьного репертуара.', '2026-10-04 10:00:00', 'Театр'),
(6, 'Открытый микрофон: читаем стихи со сцены', 'В актовом зале звучали студенческие стихи и проза, а зрители выбирали лучшее выступление.', '2026-10-11 14:00:00', 'Театр'),
(7, 'Репетиция декораций к «Осеннему балу»', 'Кружок собирал световую схему и проверял звук в актовом зале перед общим прогоном.', '2026-10-15 15:00:00', 'Театр'),
(8, 'Мюзикл в Доме культуры: второй состав', 'Группа из двадцати человек отыграла мюзикл и напела финальную песню без микрофонов.', '2026-10-22 10:00:00', 'Театр'),
(9, 'Джазовый квартал на школьной сцене', 'Музыкальный кружок собрал ансамбль из учеников и сыграл стандартные темы в живом звучании.', '2026-10-07 11:00:00', 'Музыка'),
(10, 'Сольный концерт: бард и акустика', 'На вечере выступили четыре солиста с гитарой, а слушатели выбрали лучшую песню вечера.', '2026-10-13 13:00:00', 'Музыка'),
(11, 'Репетиция оркестра перед фестивалем', 'Оркестр кружка повторил программу фестиваля и отдельно отработал вступление всех частей.', '2026-10-20 16:00:00', 'Музыка'),
(12, 'Итоги фестиваля «Звучит весна»', 'На фестивале выступили кружки со всей школы, а лучшим номером признали выступление оркестра.', '2026-11-03 10:00:00', 'Музыка')
ON DUPLICATE KEY UPDATE
    title = VALUES(title),
    content = VALUES(content),
    created_at = VALUES(created_at),
    club = VALUES(club);

INSERT INTO contacts (id, name, email, address, working_hours) VALUES
(1, 'Редакция творческих новостей', 'news@college.test', 'Главный корпус, каб. 205', 'Пн–Пт 09:00–16:00'),
(2, 'Руководители кружков', 'clubs@college.test', 'Корпус 2, каб. 108', 'Пн–Пт 10:00–15:00')
ON DUPLICATE KEY UPDATE
    name = VALUES(name),
    email = VALUES(email),
    address = VALUES(address),
    working_hours = VALUES(working_hours);

INSERT INTO users (id, name, email, password_hash, role) VALUES
(1, 'Сафин Студент', 'student@college.test', '$2y$10$Hgszgb3j8cmggvvTDPnHDOegakBViAyF0ihYuUtFkOwf9izg9xFAe', 'user'),
(2, 'Редактор Новостей', 'editor@college.test', '$2y$10$hXwlvYgawYxqi7s1SnvSsekcZTfdgW8oidKtJEuUlBXqHzDQ6oCSu', 'admin')
ON DUPLICATE KEY UPDATE
    name = VALUES(name),
    password_hash = VALUES(password_hash),
    role = VALUES(role);
