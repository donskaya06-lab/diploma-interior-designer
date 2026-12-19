-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: localhost
-- Время создания: Июн 23 2026 г., 11:37
-- Версия сервера: 8.0.45
-- Версия PHP: 8.2.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
--
-- База данных: `liniastilya_db`
--

-- --------------------------------------------------------

--
-- Структура таблицы `chat_messages`
--

CREATE TABLE `chat_messages` (
  `id` int NOT NULL,
  `request_id` int NOT NULL,
  `sender_id` int NOT NULL,
  `message` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `chat_messages`
--

INSERT INTO `chat_messages` (`id`, `request_id`, `sender_id`, `message`, `created_at`) VALUES
(1, 6, 10, 'добрый день, Алексей', '2026-06-23 10:37:33'),
(2, 6, 1, 'Добрый день!', '2026-06-23 10:45:35');

-- --------------------------------------------------------

--
-- Структура таблицы `consultations`
--

CREATE TABLE `consultations` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `service` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `message` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `designer_profiles`
--

CREATE TABLE `designer_profiles` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `bio` text COLLATE utf8mb4_general_ci,
  `education` text COLLATE utf8mb4_general_ci,
  `avatar` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `contacts` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `designer_profiles`
--

INSERT INTO `designer_profiles` (`id`, `user_id`, `bio`, `education`, `avatar`, `contacts`) VALUES
(1, 1, 'Алексей Владимирович специализируется на создании лаконичных, функциональных пространств в стиле современного минимализма. В своих проектах он делает акцент на чистоте линий, рациональном использовании площади и интеграции инновационных материалов: стекла, металла, бетона. Его подход основан на принципах эргономики и визуальной сдержанности.', 'МАРХИ — Архитектура', 'img/дизайнеры/Алексей Волков.jpg', '+7 (999) 123-45-67'),
(2, 2, 'Оливия Марковна - признанный эксперт в создании изысканных интерьеров, объединяющих классические традиции с современными трендами. В своих проектах она мастерски работает с фактурами, сложными цветовыми палитрами и авторским декором, придавая каждому пространству индивидуальность и статусность. Оливия уделяет особое внимание сценариям освещения, подбору мебели и текстиля, обеспечивая гармонию между эстетикой и комфортом. Её подход характеризуется вниманием к пожеланиям клиента и безупречным контролем качества на всех этапах реализации.', 'Институт «Британская высшая школа дизайна»(BHSAD)', 'img/дизайнеры/Оливия Лоран.png', '+7 (999) 555-01-02'),
(6, 3, 'Елена Сергеевна - эксперт в области создания уютных, экологичных интерьеров, вдохновлённых природой. В своих работах она использует натуральные материалы: дерево, лён, камень, живые растения, формируя тёплую и расслабляющую атмосферу. Елена уделяет особое внимание тактильным ощущениям, цветовому балансу и индивидуальному подходу к каждому клиенту, превращая пространство в отражение личности заказчика.', 'РГАУ-МСХА им. К.А. Тимирязева', 'img/дизайнеры/Елена Соколова.jpg', '+7 (999) 987-65-43');

-- --------------------------------------------------------

--
-- Структура таблицы `portfolio_items`
--

CREATE TABLE `portfolio_items` (
  `id` int NOT NULL,
  `designer_id` int NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `image` varchar(3000) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `category` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `portfolio_items`
--

INSERT INTO `portfolio_items` (`id`, `designer_id`, `title`, `description`, `image`, `category`, `created_at`) VALUES
(4, 3, 'Гармония камня и дерева', 'Современный минимализм с акцентами на натуральные материалы и эргономику.\r\n\r\nРешение:\r\n- Рабочее место интегрировано в спальную зону через деревянный портал-нишу без визуального шума.\r\n- Шкафы с глухими матовыми фасадами и скрытыми ручками. Открытый стеллаж с LED-подсветкой разбивает монолитность.\r\n- Многоуровневый свет: ниша за изголовьем с мягкой подсветкой, точечные светильники, бра у стола и кровати.\r\n- Теплый серый, молочный, коричневый. Акцент — оливково-зеленый текстиль (кресло, плед).\r\n- Шпон/массив дерева, паркет, велюр, декоративная штукатурка под камень.\r\nРезультат:\r\nФункциональный интерьер, объединяющий работу и отдых. Визуальная тишина благодаря скрытому хранению и теплому освещению помогает быстро переключаться между режимами «работа» и «сон».', '[\"uploads\\/portfolio\\/work_69fe61422db106.51508599.jpeg\",\"uploads\\/portfolio\\/work_69fe61422dda97.28564206.jpeg\",\"uploads\\/portfolio\\/work_69fe61422df901.86225697.jpeg\",\"uploads\\/portfolio\\/work_69fe61422e1fa5.37335257.jpeg\",\"uploads\\/portfolio\\/work_69fe61422e4877.46328549.jpeg\"]', 'Квартира', '2026-05-08 22:18:42');

-- --------------------------------------------------------

--
-- Структура таблицы `service_requests`
--

CREATE TABLE `service_requests` (
  `id` int NOT NULL,
  `client_id` int DEFAULT NULL,
  `designer_id` int NOT NULL,
  `message` text COLLATE utf8mb4_general_ci NOT NULL,
  `status` enum('new','accepted','rejected','completed') COLLATE utf8mb4_general_ci DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `client_name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT '',
  `client_email` varchar(100) COLLATE utf8mb4_general_ci DEFAULT '',
  `client_phone` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `service_requests`
--

INSERT INTO `service_requests` (`id`, `client_id`, `designer_id`, `message`, `status`, `created_at`, `client_name`, `client_email`, `client_phone`) VALUES
(4, 1, 1, 'ремонт гостинной', 'accepted', '2026-05-08 18:35:47', 'А', 'donskaya06@gmail.com', NULL),
(6, 10, 1, 'Ремонт в детской комнате', 'accepted', '2026-06-23 10:29:41', 'Алевтина', 'alev521@gmail.com', '');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('user','designer','admin') COLLATE utf8mb4_general_ci DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Волков Алексей Владимирович', 'volkov@mail.ru', '$2y$10$YCS1NUXB/PvwNEk816GePe9M/r5BBr7.xxkutyqJrpZN16GmwxloC', 'designer', '2026-05-08 17:32:08'),
(2, 'Лоран Оливия Марковна', 'loran@mail.ru', '$2y$10$sMheckevHOlKS7gyOWDSZuMi9WoxF/ALL0q6aouI.okqdKg7Xu2Oa', 'designer', '2026-05-08 17:54:46'),
(3, 'Соколова Елена Сергеевна', 'elenas@yandex.ru', '$2y$10$UUe0zGtiNlJPjodo45OlhuKeyfr6VbpsV447LRIojiILbvlHE.U/W', 'designer', '2026-05-08 18:16:17'),
(7, 'Алина', 'donskaya06@gmail.com', '$2y$10$JKr/doOyJnP5es.6vmt5CeMpdot/mIBEaq4d2SqC0VNjySEuaMSUm', 'user', '2026-05-26 13:52:36'),
(9, 'Кристина', 'kris666@gmail.com', '$2y$10$8aUGs7OGZ2zBWkfo4kmJlufj9kU.sXo1b25QRIkWijvIcqt1p0SwC', 'user', '2026-05-29 18:51:44'),
(10, 'Алевтина', 'alev521@gmail.com', '$2y$10$fzrmltY3GZU2b1grZfu/RusDfkJnY6jO3QRWRaw/UOFfElf5/chpO', 'user', '2026-06-22 10:29:54');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `consultations`
--
ALTER TABLE `consultations`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `designer_profiles`
--
ALTER TABLE `designer_profiles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `portfolio_items`
--
ALTER TABLE `portfolio_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `designer_id` (`designer_id`);

--
-- Индексы таблицы `service_requests`
--
ALTER TABLE `service_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `designer_id` (`designer_id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `chat_messages`
--
ALTER TABLE `chat_messages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `consultations`
--
ALTER TABLE `consultations`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `designer_profiles`
--
ALTER TABLE `designer_profiles`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `portfolio_items`
--
ALTER TABLE `portfolio_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `service_requests`
--
ALTER TABLE `service_requests`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `designer_profiles`
--
ALTER TABLE `designer_profiles`
  ADD CONSTRAINT `designer_profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `portfolio_items`
--
ALTER TABLE `portfolio_items`
  ADD CONSTRAINT `portfolio_items_ibfk_1` FOREIGN KEY (`designer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `service_requests`
--
ALTER TABLE `service_requests`
  ADD CONSTRAINT `service_requests_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `service_requests_ibfk_2` FOREIGN KEY (`designer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;







ПРИЛОЖЕНИЕ А




-- SQL-скрипт создания базы данных liniastilya_db

CREATE DATABASE IF NOT EXISTS liniastilya_db 
CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE liniastilya_db;

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `role` enum('user','designer') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `designer_profiles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `bio` text,
  `education` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `contacts` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `portfolio_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `designer_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text,
  `image` json DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`designer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `service_requests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) DEFAULT NULL,
  `designer_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `status` enum('new','accepted','rejected','in_progress','completed') DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `client_name` varchar(255) DEFAULT NULL,
  `client_email` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`client_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`designer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `consultations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `service` varchar(100) DEFAULT NULL,
  `message` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `chat_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `request_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`request_id`) REFERENCES `service_requests`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`sender_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;