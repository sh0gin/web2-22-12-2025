-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Хост: MySQL-8.0
-- Время создания: Дек 25 2025 г., 23:25
-- Версия сервера: 8.0.41
-- Версия PHP: 8.2.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `web1-04-12-2025`
--

-- --------------------------------------------------------

--
-- Структура таблицы `courses`
--

CREATE TABLE `courses` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `hours` int NOT NULL,
  `img` varchar(255) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `price` decimal(10,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `courses`
--

INSERT INTO `courses` (`id`, `name`, `description`, `hours`, `img`, `start_date`, `end_date`, `price`) VALUES
(1, 'Программирование', 'ООП, функции, базовые методы', 1, 'MZBXlLhCFZFynC7YXpTmUqUUN2W41mlr.jpeg', '2025-12-31', '2026-12-31', 3000),
(2, 'Анализ данных', 'SQL, Excel', 10, 'aJeMSg9uCkXMaxX6E4X7lGTFZYxFcx1X.jpeg', '2026-02-01', '2026-03-31', 5600),
(4, '1', '1', 1, 'urok.txt', '2025-12-09', '2025-12-09', 1),
(13, '123', '123', 2, '2t-hP4IUK8og78sLo43VZC2UB-j9ub9n.jpeg', '2222-02-22', '2222-02-22', 123),
(14, '2314234', '234234', 2, 'cB8PataPUSAtJL02fzRVbcF2a1XGpST2.jpeg', '2222-02-22', '2222-02-22', 233),
(15, '3', '3', 3, 'mpic_Ot3JQ.jpg', '2025-12-26', '2025-12-26', 3434);

-- --------------------------------------------------------

--
-- Структура таблицы `payment_status`
--

CREATE TABLE `payment_status` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `payment_status`
--

INSERT INTO `payment_status` (`id`, `title`) VALUES
(1, 'Ожидает оплаты'),
(2, 'Успешно'),
(3, 'Отклоненно');

-- --------------------------------------------------------

--
-- Структура таблицы `role`
--

CREATE TABLE `role` (
  `id` int NOT NULL,
  `role` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `role`
--

INSERT INTO `role` (`id`, `role`) VALUES
(1, 'user'),
(2, 'admin');

-- --------------------------------------------------------

--
-- Структура таблицы `status`
--

CREATE TABLE `status` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `status`
--

INSERT INTO `status` (`id`, `title`) VALUES
(1, 'start'),
(2, 'end'),
(3, 'in future');

-- --------------------------------------------------------

--
-- Структура таблицы `user`
--

CREATE TABLE `user` (
  `id` int NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` int NOT NULL DEFAULT '0',
  `authKey` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `user`
--

INSERT INTO `user` (`id`, `email`, `password`, `role_id`, `authKey`, `name`) VALUES
(4, 'Mail13_@mail.ru', '$2y$13$uQbsYQLQIAnOSkDkVvxrJOOPuzraSAQ8fYV3xMONmhokWuHG48GcW', 1, 'SOZKPWfhBoF6LxEEBTO4ZL1fI_hBhWjJ', 'Egr]'),
(11, 'admin', '$2y$13$26qrOoLUeStyMnATMiJ49e3IenvjnsNAZ/4HZAcywXwNei2mF8AUS', 2, 'rO74MgEqEIWzZYKM0g2rVEfMlEmQc3c0', 'admin'),
(16, 'tigr123655@gmail.com', '$2y$13$26qrOoLUeStyMnATMiJ49e3IenvjnsNAZ/4HZAcywXwNei2mF8AUS', 1, 'p8y23022rsLGhKPqJpd4y9-j0pHdrQnc', 'tgri'),
(18, 'tigr123655@gmail.ru', '$2y$13$ygCagPYsW4/HpGUzunWqK.UL4esPViBrizKEmLZJ0H2f74CPQicvm', 1, 'zVj9iFqMe-TPuq3rjNq54Nig2ROCydxL', 'Egor'),
(19, 'tigr12345@gmail.com', '$2y$13$bC4MKnQpuEIYR/YddQd2EuyI/jvdVtKHesXk5PZABOSV4cS5eO57a', 1, NULL, 'This name'),
(20, 'tigr123655@gmail.comsd', '$2y$13$3tfun9inhxMUZPecP2WmZOjjaq8CM8s4/MvFWlhuxTIcLahQ1Thpe', 1, 'l9JYQdpQwEVyJiwNnjBHiGdd5oBjgPsW', NULL),
(22, 'tigr@mail.ru', '$2y$13$FUqKgjmDsyPeWy7zFxYZTum0jdiTzltmwIpJVwWS.Gn5mXoSVFF5.', 1, 'EluGSkooSkBOZz5P1FqZaZmq5QWu1Fyx', NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `user_order`
--

CREATE TABLE `user_order` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `course_id` int NOT NULL,
  `status_id` int NOT NULL,
  `payment_status_id` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `user_order`
--

INSERT INTO `user_order` (`id`, `user_id`, `course_id`, `status_id`, `payment_status_id`, `created_at`) VALUES
(5, 4, 1, 2, 2, '2025-12-10 09:30:05'),
(6, 11, 2, 2, 2, '2025-12-10 09:30:05'),
(9, 16, 1, 3, 1, '2025-12-15 15:18:16'),
(10, 16, 2, 3, 1, '2025-12-16 22:35:13');

-- --------------------------------------------------------

--
-- Структура таблицы `video`
--

CREATE TABLE `video` (
  `id` int NOT NULL,
  `courses_id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `video_link` varchar(255) NOT NULL,
  `hours` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `video`
--

INSERT INTO `video` (`id`, `courses_id`, `name`, `description`, `video_link`, `hours`) VALUES
(1, 2, 'Вводный урок1_01122', 'О курсе \"Программирование\"', '1.mp3', 1),
(2, 2, 'Вводный урок', 'О курсе \"Анализ данных\"', '2.mp3', 3),
(3, 1, '12', '12', '12', 2),
(4, 1, 'Thirs lessons', 'Opisanie', 'olink', 12),
(6, 1, '123', '12', '12', 12),
(7, 1, '3132', '234', '234', 234),
(8, 1, '1', '1', '1', 1),
(9, 2, '1', '1', '1', 1),
(10, 2, '1', '1', '1', 1),
(13, 2, '1', '1', '1', 1),
(14, 13, '1', '1', '', 1),
(15, 4, '1', '1', 'https://super-tube.cc/video/v99999', 1);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `payment_status`
--
ALTER TABLE `payment_status`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `status`
--
ALTER TABLE `status`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email_3` (`email`),
  ADD KEY `email` (`email`),
  ADD KEY `email_2` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- Индексы таблицы `user_order`
--
ALTER TABLE `user_order`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `payment_status_id` (`payment_status_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `status_id` (`status_id`);

--
-- Индексы таблицы `video`
--
ALTER TABLE `video`
  ADD PRIMARY KEY (`id`),
  ADD KEY `courses_id` (`courses_id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT для таблицы `payment_status`
--
ALTER TABLE `payment_status`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `role`
--
ALTER TABLE `role`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `status`
--
ALTER TABLE `status`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `user`
--
ALTER TABLE `user`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT для таблицы `user_order`
--
ALTER TABLE `user_order`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT для таблицы `video`
--
ALTER TABLE `video`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `user_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `role` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `user_order`
--
ALTER TABLE `user_order`
  ADD CONSTRAINT `user_order_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `user_order_ibfk_2` FOREIGN KEY (`payment_status_id`) REFERENCES `payment_status` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `user_order_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `user_order_ibfk_4` FOREIGN KEY (`status_id`) REFERENCES `status` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `video`
--
ALTER TABLE `video`
  ADD CONSTRAINT `video_ibfk_1` FOREIGN KEY (`courses_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
