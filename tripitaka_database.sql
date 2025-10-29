-- ຖານຂໍ້ມູນສຳລັບເວັບແອັບອ່ານພຣະໄຕຣປິດົກ
-- Tripitaka Reading Web Application Database Schema

-- ລຶບຖານຂໍ້ມູນເກົ່າຖ້າມີ (Drop database if exists)
DROP DATABASE IF EXISTS tripitaka_db;
CREATE DATABASE tripitaka_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tripitaka_db;

-- ຕາຕະລາງ: ປະເພດພຣະໄຕຣປິດົກ (Tripitaka Categories)
-- ແບ່ງເປັນ 3 ປະເພດຫຼັກ: ວິໄນປິດົກ, ສຸຕຕັນປິດົກ, ອະພິທັມມະປິດົກ
CREATE TABLE pitaka_categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name_lo VARCHAR(100) NOT NULL COMMENT 'ຊື່ພາສາລາວ',
    name_en VARCHAR(100) COMMENT 'ຊື່ພາສາອັງກິດ',
    name_pali VARCHAR(100) COMMENT 'ຊື່ພາສາບາລີ',
    description TEXT COMMENT 'ຄຳອະທິບາຍ',
    order_number INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ຕາຕະລາງ: ໝວດໝູ່ຫຼັກ (Main Collections)
-- ເຊັ່ນ: ທີຆະນິກາຍ, ມັຊຊິມະນິກາຍ, ສັງຍຸຕຕະນິກາຍ ແລະ ອື່ນໆ
CREATE TABLE collections (
    id INT PRIMARY KEY AUTO_INCREMENT,
    pitaka_id INT NOT NULL,
    name_lo VARCHAR(150) NOT NULL,
    name_en VARCHAR(150),
    name_pali VARCHAR(150),
    description TEXT,
    order_number INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pitaka_id) REFERENCES pitaka_categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ຕາຕະລາງ: ໝວດຍ່ອຍ (Sub-collections/Vaggas)
CREATE TABLE sub_collections (
    id INT PRIMARY KEY AUTO_INCREMENT,
    collection_id INT NOT NULL,
    name_lo VARCHAR(150) NOT NULL,
    name_en VARCHAR(150),
    name_pali VARCHAR(150),
    description TEXT,
    order_number INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (collection_id) REFERENCES collections(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ຕາຕະລາງ: ໜັງສື/ສູດ (Books/Suttas)
CREATE TABLE books (
    id INT PRIMARY KEY AUTO_INCREMENT,
    sub_collection_id INT,
    collection_id INT,
    title_lo VARCHAR(255) NOT NULL,
    title_en VARCHAR(255),
    title_pali VARCHAR(255),
    author VARCHAR(100) COMMENT 'ຜູ້ແປ/ຜູ້ຮຽບຮຽງ',
    description TEXT,
    summary TEXT COMMENT 'ບົດສະຫຼຸບ',
    total_chapters INT DEFAULT 0,
    total_verses INT DEFAULT 0,
    order_number INT DEFAULT 0,
    cover_image VARCHAR(255) COMMENT 'ຮູບປົກ',
    language VARCHAR(10) DEFAULT 'lo' COMMENT 'ພາສາ: lo, pali, th',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (sub_collection_id) REFERENCES sub_collections(id) ON DELETE SET NULL,
    FOREIGN KEY (collection_id) REFERENCES collections(id) ON DELETE CASCADE,
    INDEX idx_title (title_lo),
    INDEX idx_language (language)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ຕາຕະລາງ: ບົດທີ່/ໝວດ (Chapters/Sections)
CREATE TABLE chapters (
    id INT PRIMARY KEY AUTO_INCREMENT,
    book_id INT NOT NULL,
    chapter_number INT NOT NULL,
    title_lo VARCHAR(255) NOT NULL,
    title_en VARCHAR(255),
    title_pali VARCHAR(255),
    description TEXT,
    total_verses INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    INDEX idx_book_chapter (book_id, chapter_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ຕາຕະລາງ: ບົດພາກ/ຂໍ້ຄວາມ (Verses/Passages)
CREATE TABLE verses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    chapter_id INT NOT NULL,
    verse_number INT NOT NULL,
    content_lo TEXT NOT NULL COMMENT 'ເນື້ອຫາພາສາລາວ',
    content_pali TEXT COMMENT 'ເນື້ອຫາພາສາບາລີ',
    content_en TEXT COMMENT 'ເນື້ອຫາພາສາອັງກິດ',
    translation_note TEXT COMMENT 'ໝາຍເຫດການແປ',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (chapter_id) REFERENCES chapters(id) ON DELETE CASCADE,
    FULLTEXT INDEX ft_content (content_lo, content_pali),
    INDEX idx_chapter_verse (chapter_id, verse_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ຕາຕະລາງ: ຜູ້ໃຊ້ (Users)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    profile_image VARCHAR(255),
    role ENUM('admin', 'editor', 'user') DEFAULT 'user',
    is_active BOOLEAN DEFAULT TRUE,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ຕາຕະລາງ: ບຸກມາກ (Bookmarks)
CREATE TABLE bookmarks (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    chapter_id INT,
    verse_id INT,
    note TEXT COMMENT 'ບັນທຶກສ່ວນຕົວ',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (chapter_id) REFERENCES chapters(id) ON DELETE CASCADE,
    FOREIGN KEY (verse_id) REFERENCES verses(id) ON DELETE CASCADE,
    INDEX idx_user_book (user_id, book_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ຕາຕະລາງ: ປະຫວັດການອ່ານ (Reading History)
CREATE TABLE reading_history (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    chapter_id INT,
    verse_id INT,
    last_position INT COMMENT 'ຕຳແໜ່ງທີ່ອ່ານຄ້າງໄວ້',
    progress_percent DECIMAL(5,2) DEFAULT 0.00 COMMENT '% ຄວາມຄືບໜ້າ',
    reading_time INT DEFAULT 0 COMMENT 'ເວລາອ່ານ (ນາທີ)',
    last_read_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (chapter_id) REFERENCES chapters(id) ON DELETE SET NULL,
    FOREIGN KEY (verse_id) REFERENCES verses(id) ON DELETE SET NULL,
    UNIQUE KEY unique_user_book (user_id, book_id),
    INDEX idx_user_recent (user_id, last_read_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ຕາຕະລາງ: ຄຳສັບພາສາບາລີ (Pali Dictionary)
CREATE TABLE pali_dictionary (
    id INT PRIMARY KEY AUTO_INCREMENT,
    pali_word VARCHAR(100) NOT NULL,
    pali_meaning TEXT,
    lao_meaning TEXT NOT NULL,
    english_meaning TEXT,
    example TEXT COMMENT 'ຕົວຢ່າງການໃຊ້',
    pronunciation VARCHAR(100) COMMENT 'ການອອກສຽງ',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_pali_word (pali_word),
    FULLTEXT INDEX ft_pali (pali_word, lao_meaning)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ຕາຕະລາງ: ຄຳຄິດເຫັນ/ທັດສະນະ (Comments/Reflections)
CREATE TABLE comments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    book_id INT,
    chapter_id INT,
    verse_id INT,
    parent_comment_id INT COMMENT 'ສຳລັບຕອບກັບ comment',
    content TEXT NOT NULL,
    likes_count INT DEFAULT 0,
    is_approved BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (chapter_id) REFERENCES chapters(id) ON DELETE CASCADE,
    FOREIGN KEY (verse_id) REFERENCES verses(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_comment_id) REFERENCES comments(id) ON DELETE CASCADE,
    INDEX idx_book_approved (book_id, is_approved),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ຕາຕະລາງ: ການຄົ້ນຫາທີ່ນິຍົມ (Popular Searches)
CREATE TABLE search_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    search_query VARCHAR(255) NOT NULL,
    results_count INT DEFAULT 0,
    search_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_query (search_query),
    INDEX idx_date (search_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ຕາຕະລາງ: ການຕັ້ງຄ່າຜູ້ໃຊ້ (User Settings)
CREATE TABLE user_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL UNIQUE,
    font_size INT DEFAULT 16 COMMENT 'ຂະໜາດຕົວອັກສອນ',
    font_family VARCHAR(50) DEFAULT 'Noto Sans Lao',
    theme VARCHAR(20) DEFAULT 'light' COMMENT 'light, dark, sepia',
    auto_bookmark BOOLEAN DEFAULT TRUE,
    show_pali BOOLEAN DEFAULT TRUE,
    notification_enabled BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ຕາຕະລາງ: ສະຖິຕິ (Statistics)
CREATE TABLE statistics (
    id INT PRIMARY KEY AUTO_INCREMENT,
    stat_date DATE NOT NULL,
    total_users INT DEFAULT 0,
    active_users INT DEFAULT 0,
    total_reads INT DEFAULT 0,
    popular_book_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (popular_book_id) REFERENCES books(id) ON DELETE SET NULL,
    UNIQUE KEY unique_stat_date (stat_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ເພີ່ມຂໍ້ມູນຕົວຢ່າງ (Sample Data)
-- 1. ປະເພດພຣະໄຕຣປິດົກ
INSERT INTO pitaka_categories (name_lo, name_en, name_pali, description, order_number) VALUES
('ວິໄນປິດົກ', 'Vinaya Pitaka', 'Vinaya Piṭaka', 'ພຣະວິໄນ ບົດບັນຍັດ ກົດລະບຽບສຳລັບພະສົງ', 1),
('ສຸຕຕັນປິດົກ', 'Sutta Pitaka', 'Sutta Piṭaka', 'ພຣະສູດ ພຣະທຳເທດສະໜາຂອງພຣະພຸດທະເຈົ້າ', 2),
('ອະພິທັມມະປິດົກ', 'Abhidhamma Pitaka', 'Abhidhamma Piṭaka', 'ພຣະອະພິທັມ ຫຼັກທັມທີ່ເລິກເຊິ່ງ', 3);

-- 2. ໝວດໝູ່ໃນສຸຕຕັນປິດົກ
INSERT INTO collections (pitaka_id, name_lo, name_en, name_pali, order_number) VALUES
(2, 'ທີຄະນິກາຍ', 'Long Discourses', 'Dīgha Nikāya', 1),
(2, 'ມັຊຊິມະນິກາຍ', 'Middle Length Discourses', 'Majjhima Nikāya', 2),
(2, 'ສັງຍຸຕຕະນິກາຍ', 'Connected Discourses', 'Saṃyutta Nikāya', 3),
(2, 'ອັງຄຸຕຕະລະນິກາຍ', 'Numerical Discourses', 'Aṅguttara Nikāya', 4),
(2, 'ຂຸທທະກະນິກາຍ', 'Minor Collection', 'Khuddaka Nikāya', 5);

-- 3. ຜູ້ໃຊ້ຕົວຢ່າງ (ລະຫັດຜ່ານ: password123)
INSERT INTO users (username, email, password_hash, full_name, role) VALUES
('admin', 'admin@tripitaka.la', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ຜູ້ຄຸ້ມຄອງລະບົບ', 'admin'),
('user1', 'user1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ຜູ້ໃຊ້ທົດລອງ', 'user');

-- 4. ຕົວຢ່າງຄຳສັບບາລີ
INSERT INTO pali_dictionary (pali_word, lao_meaning, english_meaning) VALUES
('Buddha', 'ພຣະພຸດທະເຈົ້າ, ຜູ້ຮູ້ແຈ້ງ', 'The Enlightened One'),
('Dhamma', 'ທຳ, ຄຳສອນ', 'Teaching, Truth, Law'),
('Sangha', 'ສັງຄະ, ຊຸມຊົນພະສົງ', 'Community of monks'),
('Sutta', 'ສູດ, ພຣະທຳເທດສະໜາ', 'Discourse'),
('Nibbana', 'ນິບພານ, ຄວາມດັບສະຫງົບ', 'Nirvana, Liberation');

-- Views ສຳລັບການສະແດງຜົນ
-- View: ລາຍການໜັງສືພ້ອມຂໍ້ມູນທີ່ສົມບູນ
CREATE VIEW vw_books_detail AS
SELECT 
    b.id,
    b.title_lo,
    b.title_pali,
    b.description,
    b.total_chapters,
    b.total_verses,
    b.cover_image,
    c.name_lo as collection_name,
    pc.name_lo as pitaka_name,
    sc.name_lo as sub_collection_name
FROM books b
LEFT JOIN collections c ON b.collection_id = c.id
LEFT JOIN pitaka_categories pc ON c.pitaka_id = pc.id
LEFT JOIN sub_collections sc ON b.sub_collection_id = sc.id;

-- View: ສະຖິຕິການອ່ານຂອງຜູ້ໃຊ້
CREATE VIEW vw_user_reading_stats AS
SELECT 
    u.id as user_id,
    u.username,
    COUNT(DISTINCT rh.book_id) as books_read,
    SUM(rh.reading_time) as total_reading_time,
    AVG(rh.progress_percent) as avg_progress
FROM users u
LEFT JOIN reading_history rh ON u.id = rh.user_id
GROUP BY u.id, u.username;

-- Stored Procedures
-- ອັບເດດສະຖິຕິການອ່ານ
DELIMITER //
CREATE PROCEDURE sp_update_reading_progress(
    IN p_user_id INT,
    IN p_book_id INT,
    IN p_chapter_id INT,
    IN p_verse_id INT,
    IN p_progress DECIMAL(5,2)
)
BEGIN
    INSERT INTO reading_history (user_id, book_id, chapter_id, verse_id, progress_percent)
    VALUES (p_user_id, p_book_id, p_chapter_id, p_verse_id, p_progress)
    ON DUPLICATE KEY UPDATE
        chapter_id = p_chapter_id,
        verse_id = p_verse_id,
        progress_percent = p_progress,
        last_read_at = CURRENT_TIMESTAMP;
END //

-- ຄົ້ນຫາເນື້ອຫາ
CREATE PROCEDURE sp_search_content(
    IN p_search_query VARCHAR(255),
    IN p_user_id INT
)
BEGIN
    -- ບັນທຶກການຄົ້ນຫາ
    INSERT INTO search_logs (user_id, search_query, search_date)
    VALUES (p_user_id, p_search_query, CURRENT_TIMESTAMP);
    
    -- ຄົ້ນຫາ
    SELECT 
        v.id,
        v.content_lo,
        v.verse_number,
        ch.title_lo as chapter_title,
        b.title_lo as book_title,
        MATCH(v.content_lo, v.content_pali) AGAINST(p_search_query) as relevance
    FROM verses v
    JOIN chapters ch ON v.chapter_id = ch.id
    JOIN books b ON ch.book_id = b.id
    WHERE MATCH(v.content_lo, v.content_pali) AGAINST(p_search_query IN NATURAL LANGUAGE MODE)
    ORDER BY relevance DESC
    LIMIT 50;
END //

DELIMITER ;

-- Triggers
-- ອັບເດດຈຳນວນບົດທີ່ໃນໜັງສື
DELIMITER //
CREATE TRIGGER tr_update_book_chapters
AFTER INSERT ON chapters
FOR EACH ROW
BEGIN
    UPDATE books 
    SET total_chapters = (SELECT COUNT(*) FROM chapters WHERE book_id = NEW.book_id)
    WHERE id = NEW.book_id;
END //

-- ອັບເດດຈຳນວນຂໍ້ຄວາມໃນບົດທີ່
CREATE TRIGGER tr_update_chapter_verses
AFTER INSERT ON verses
FOR EACH ROW
BEGIN
    UPDATE chapters 
    SET total_verses = (SELECT COUNT(*) FROM verses WHERE chapter_id = NEW.chapter_id)
    WHERE id = NEW.chapter_id;
    
    UPDATE books 
    SET total_verses = (SELECT COUNT(*) FROM verses v 
                        JOIN chapters ch ON v.chapter_id = ch.id 
                        WHERE ch.book_id = (SELECT book_id FROM chapters WHERE id = NEW.chapter_id))
    WHERE id = (SELECT book_id FROM chapters WHERE id = NEW.chapter_id);
END //

DELIMITER ;

-- ສິດການໃຊ້ງານ (Permissions)
-- ສ້າງຜູ້ໃຊ້ຖານຂໍ້ມູນ
-- CREATE USER 'tripitaka_user'@'localhost' IDENTIFIED BY 'your_secure_password';
-- GRANT SELECT, INSERT, UPDATE, DELETE ON tripitaka_db.* TO 'tripitaka_user'@'localhost';
-- FLUSH PRIVILEGES;

-- ສິ້ນສຸດການສ້າງຖານຂໍ້ມູນ
