-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Дек 11 2026 г., 20:57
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
-- База данных: `ads_db`
--

-- --------------------------------------------------------

--
-- Структура таблицы `advertisements`
--

CREATE TABLE `advertisements` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `client_id` int(11) NOT NULL,
  `city_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL,
  `status_id` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `advertisements`
--

INSERT INTO `advertisements` (`id`, `title`, `description`, `price`, `photo`, `client_id`, `city_id`, `type_id`, `status_id`) VALUES
(1, 'Panasonic KX-TS2365', 'Отличный проводной телефон, работает от розетки. Состояние нового.', 1500.00, '3662af3d9b08a2be88681da979e4f28e.jpg', 1, 1, 1, 3),
(5, 'Siemens Gigaset A170', 'телефоооон', 9900.00, '9260095eb0683e7629c11bdf00934712.jpg', 1, 1, 3, 2),
(7, 'редми 16', 'красивый телефон', 15000.00, '2953d759475273ec7cf4c34baac839ad.jpg', 1, 4, 3, 1),
(8, 'редми 16 про', 'красивый', 40000.00, '40b651f49668c26b3d9b0d3f9122bbd8.jpg', 2, 1, 3, 1),
(9, 'айфон 18 про', 'Красота', 90000.00, '12fbb93e8bc3bf583dadafe2579dc0d9.jpg', 1, 1, 3, 1),
(10, 'Nokia 3310 (новая версия)', 'Легендарная модель, идеальна как запасной вариант', 5000.00, '5ee111efaa9f073116e74891b46d68dc.jpg', 7, 4, 4, 1);

-- --------------------------------------------------------

--
-- Структура таблицы `ad_statuses`
--

CREATE TABLE `ad_statuses` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `ad_statuses`
--

INSERT INTO `ad_statuses` (`id`, `name`) VALUES
(1, 'Активно'),
(2, 'Продано'),
(3, 'Снято'),
(6, 'забронировано');

-- --------------------------------------------------------

--
-- Структура таблицы `ad_types`
--

CREATE TABLE `ad_types` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `ad_types`
--

INSERT INTO `ad_types` (`id`, `name`) VALUES
(1, 'Стационарный телефон'),
(2, 'Радиотелефон'),
(3, 'Смартфон'),
(4, 'Кнопочный телефон');

-- --------------------------------------------------------

--
-- Структура таблицы `cities`
--

CREATE TABLE `cities` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `cities`
--

INSERT INTO `cities` (`id`, `name`) VALUES
(1, 'Волгоград'),
(2, 'Волжский'),
(3, 'Камышин'),
(4, 'Михайловка'),
(5, 'Урюпинск');

-- --------------------------------------------------------

--
-- Структура таблицы `clients`
--

CREATE TABLE `clients` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `clients`
--

INSERT INTO `clients` (`id`, `name`, `email`, `phone`) VALUES
(1, 'Арина', 'arina@example.com', '+7 900 111-11-11'),
(2, 'Мария Смирнова', 'maria@example.com', '+7 900 222-22-22'),
(3, 'ООО «Связьторг»', 'shop@example.com', '+7 844 333-33-33'),
(6, 'Анна', 'anna@example.com', '+79073489123'),
(7, 'Авдотья', 'avdotia@example.com', '+79068568568'),
(8, 'Ксенья', 'ksenia@example.com', '+79020893454');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `advertisements`
--
ALTER TABLE `advertisements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_ad_client` (`client_id`),
  ADD KEY `fk_ad_city` (`city_id`),
  ADD KEY `fk_ad_type` (`type_id`),
  ADD KEY `fk_ad_status` (`status_id`);

--
-- Индексы таблицы `ad_statuses`
--
ALTER TABLE `ad_statuses`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `ad_types`
--
ALTER TABLE `ad_types`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `advertisements`
--
ALTER TABLE `advertisements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT для таблицы `ad_statuses`
--
ALTER TABLE `ad_statuses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `ad_types`
--
ALTER TABLE `ad_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `cities`
--
ALTER TABLE `cities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `advertisements`
--
ALTER TABLE `advertisements`
  ADD CONSTRAINT `fk_ad_city` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ad_client` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ad_status` FOREIGN KEY (`status_id`) REFERENCES `ad_statuses` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ad_type` FOREIGN KEY (`type_id`) REFERENCES `ad_types` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
