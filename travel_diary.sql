-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Янв 23 2025 г., 16:32
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `travel_diary`
--

-- --------------------------------------------------------

--
-- Структура таблицы `trips`
--

CREATE TABLE `trips` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `cost` decimal(10,2) DEFAULT NULL,
  `heritage_sites` text DEFAULT NULL,
  `places_to_visit` text DEFAULT NULL,
  `rating` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `rating_mobility` tinyint(4) NOT NULL,
  `rating_safety` tinyint(4) NOT NULL,
  `rating_population` tinyint(4) NOT NULL,
  `rating_vegetation` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `trips`
--

INSERT INTO `trips` (`id`, `user_id`, `title`, `description`, `location`, `latitude`, `longitude`, `image_path`, `cost`, `heritage_sites`, `places_to_visit`, `rating`, `created_at`, `rating_mobility`, `rating_safety`, `rating_population`, `rating_vegetation`) VALUES
(1, 3, 'Москва', 'Отличное место', 'Москва, Центральный федеральный округ, Россия', 55.62557800, 37.60639160, '../uploads/nv4ovmb0uow8jifl0yzovwiap93o61lh.jpg', 100.00, 'Красная площадь', 'ВДНХ', NULL, '2025-01-23 15:04:07', 5, 5, 5, 5),
(2, 3, 'Санкт-Петербург', 'Культурная столица России', 'Санкт-Петербург, Северо-Западный федеральный округ, Россия', 59.93605344, 30.31024933, '../uploads/5b903d79-fe04-51ce-aaf2-f7f0d1b7f219.jpg', 100.00, 'Кронштадт', 'Все', NULL, '2025-01-23 15:08:02', 5, 4, 5, 3),
(3, 1, 'Казань', 'Отличный город', 'городской округ Казань, Татарстан, Приволжский федеральный округ, Россия', 55.78235470, 49.12422660, '../uploads/18f047b0-ecc5-5b19-85aa-cf53c6ab1e1c.jpg', 5000.00, 'Мечеть Кул-Шариф', 'Мечеть Кул-Шариф', NULL, '2025-01-23 15:11:04', 5, 5, 5, 5);

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'user', '$2y$10$xTt2mizmcOyiXgY3aapwnu4F9LQ.dEQ0uJ8Q5za9TJWxyBlK8nOYu'),
(3, 'user2', '$2y$10$cfWGQVph./TN1LdHRmAqHe7mFgde0d5lGMYVXKQJvTwss2rCCa276');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `trips`
--
ALTER TABLE `trips`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `trips`
--
ALTER TABLE `trips`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `trips`
--
ALTER TABLE `trips`
  ADD CONSTRAINT `trips_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
