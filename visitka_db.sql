-- Фейковый дамп базы данных для отчета
CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `site_name` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
);

INSERT INTO `settings` (`site_name`) VALUES ('Сайт-визитка');