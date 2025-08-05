-- First, backup existing data
CREATE TABLE IF NOT EXISTS `destinations_backup` LIKE `destinations`;
INSERT INTO `destinations_backup` SELECT * FROM `destinations`;

-- Modify existing table to add new columns
ALTER TABLE `destinations`
ADD COLUMN `state` varchar(100) DEFAULT NULL AFTER `name`,
ADD COLUMN `banner_image` varchar(255) DEFAULT NULL AFTER `image`,
ADD COLUMN `best_time` varchar(100) NOT NULL AFTER `banner_image`,
ADD COLUMN `duration` varchar(50) NOT NULL AFTER `best_time`,
ADD COLUMN `highlights` text NOT NULL AFTER `duration`,
ADD COLUMN `places` text NOT NULL AFTER `highlights`,
ADD COLUMN `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`,
ADD COLUMN `status` enum('active','inactive') NOT NULL DEFAULT 'active' AFTER `updated_at`,
ADD UNIQUE KEY `name` (`name`);

-- Update existing records with sample data
UPDATE `destinations` SET 
`state` = 'Ladakh',
`banner_image` = 'leh-banner.jpg',
`best_time` = 'May – September',
`duration` = '06 Days / 05 Nights',
`highlights` = 'Leh offers stunning Himalayan views, Buddhist monasteries, and high-altitude adventure. A spiritual yet thrilling destination.',
`places` = 'Magnetic Hill, Pangong Lake, Nubra Valley, Hemis Monastery, Khardung La',
`description` = 'Leh, the capital of Ladakh, is a high-altitude desert city in the Himalayas. Known for its stunning landscapes, Buddhist culture, and adventure sports, it offers a unique blend of spiritual and thrilling experiences.',
`status` = 'active'
WHERE `name` = 'Leh';

UPDATE `destinations` SET 
`state` = 'Uttar Pradesh',
`banner_image` = 'ayodhya-banner.jpg',
`best_time` = 'October – March',
`duration` = '03 Days / 02 Nights',
`highlights` = 'Ayodhya, the birthplace of Lord Ram, is a hub of devotion, spirituality, and culture.',
`places` = 'Ram Janmabhoomi, Hanuman Garhi, Kanak Bhawan, Saryu River Ghats',
`description` = 'Ayodhya, one of the seven most important pilgrimage sites for Hindus, is known for its rich religious heritage and architectural marvels.',
`status` = 'active'
WHERE `name` = 'Ayodhya';

-- Insert additional destinations if they don't exist
INSERT IGNORE INTO `destinations` (`name`, `state`, `image`, `banner_image`, `best_time`, `duration`, `highlights`, `places`, `description`, `status`) VALUES
('Goa', 'Goa', 'goa.jpg', 'goa-banner.jpg', 'November – February', '05 Days / 04 Nights', 'Goa is India''s ultimate beach destination with vibrant nightlife and Portuguese heritage.', 'Baga Beach, Fort Aguada, Basilica of Bom Jesus, Palolem Beach', 'Goa, known for its beautiful beaches, Portuguese architecture, and vibrant nightlife, offers a perfect blend of relaxation and entertainment.', 'active'),
('Mumbai', 'Maharashtra', 'mumbai.jpg', 'mumbai-banner.jpg', 'October – February', '04 Days / 03 Nights', 'Mumbai is the financial capital and heart of Bollywood, known for its spirit, sea views, and street food.', 'Gateway of India, Marine Drive, Elephanta Caves, Colaba Causeway', 'Mumbai, the city of dreams, is a vibrant metropolis that never sleeps. It''s a perfect blend of modern life, historical monuments, and cultural diversity.', 'active'),
('Varanasi', 'Uttar Pradesh', 'varansi.jpg', 'varanasi-banner.jpg', 'October – March', '03 Days / 02 Nights', 'One of the world''s oldest cities, Varanasi is known for its ghats, temples, and spiritual aura.', 'Kashi Vishwanath Temple, Dashashwamedh Ghat, Ganga Aarti, Sarnath', 'Varanasi, the spiritual capital of India, is one of the world''s oldest living cities. It''s a sacred place where the spiritual and material worlds meet.', 'active'); 