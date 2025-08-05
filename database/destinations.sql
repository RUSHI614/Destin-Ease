CREATE TABLE IF NOT EXISTS `destinations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `state` varchar(100) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `banner_image` varchar(255) DEFAULT NULL,
  `best_time` varchar(100) NOT NULL,
  `duration` varchar(50) NOT NULL,
  `highlights` text NOT NULL,
  `places` text NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample data for Leh
INSERT INTO `destinations` (`name`, `state`, `image`, `banner_image`, `best_time`, `duration`, `highlights`, `places`, `description`, `status`) VALUES
('Leh', 'Ladakh', 'leh.jpg', 'leh-banner.jpg', 'May – September', '06 Days / 05 Nights', 'Leh offers stunning Himalayan views, Buddhist monasteries, and high-altitude adventure. A spiritual yet thrilling destination.', 'Magnetic Hill, Pangong Lake, Nubra Valley, Hemis Monastery, Khardung La', 'Leh, the capital of Ladakh, is a high-altitude desert city in the Himalayas. Known for its stunning landscapes, Buddhist culture, and adventure sports, it offers a unique blend of spiritual and thrilling experiences.', 'active');

-- Insert sample data for Ayodhya
INSERT INTO `destinations` (`name`, `state`, `image`, `banner_image`, `best_time`, `duration`, `highlights`, `places`, `description`, `status`) VALUES
('Ayodhya', 'Uttar Pradesh', 'Ayodhya.jpg', 'ayodhya-banner.jpg', 'October – March', '03 Days / 02 Nights', 'Ayodhya, the birthplace of Lord Ram, is a hub of devotion, spirituality, and culture.', 'Ram Janmabhoomi, Hanuman Garhi, Kanak Bhawan, Saryu River Ghats', 'Ayodhya, one of the seven most important pilgrimage sites for Hindus, is known for its rich religious heritage and architectural marvels.', 'active'); 