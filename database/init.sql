CREATE TABLE stories
(
    id          INT AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(255) NOT NULL,
    author      VARCHAR(255),
    description TEXT,
    cover_image VARCHAR(255), -- đường dẫn ảnh bìa
    status      ENUM('ongoing', 'completed') DEFAULT 'ongoing',
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
CREATE TABLE chapters
(
    id             INT AUTO_INCREMENT PRIMARY KEY,
    story_id       INT      NOT NULL,
    chapter_number FLOAT      NOT NULL,
    title          VARCHAR(255),
    content        LONGTEXT NOT NULL,
    created_at     DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at     DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (story_id) REFERENCES stories (id) ON DELETE CASCADE,
    UNIQUE (story_id, chapter_number) -- tránh trùng chương trong cùng truyện
);
