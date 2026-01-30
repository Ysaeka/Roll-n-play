CREATE DATABASE IF NOT EXISTS rollnplay
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE rollnplay;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    username VARCHAR(100) UNIQUE,
    password_hash VARCHAR(255),
    steam_id VARCHAR(50) UNIQUE,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL,
    last_steam_sync DATETIME NULL
);

CREATE TABLE games (
    id INT AUTO_INCREMENT PRIMARY KEY,
    external_id VARCHAR(50) NOT NULL,
    platform VARCHAR(20) NOT NULL,  -- 'steam', 'rawg'
    name VARCHAR(255) NOT NULL,
    genre VARCHAR(255) NULL,
    play_modes VARCHAR(255) NULL,  -- "solo, coop, multi"
    price INT NULL,               -- en centimes
    avg_duration INT NULL,        -- en minutes
    thumbnail TEXT NULL,
    release_date DATE NULL,
    UNIQUE KEY unique_game (external_id, platform)
);

CREATE TABLE steam_library (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    game_id INT NOT NULL,
    is_owned BOOLEAN DEFAULT TRUE,
    playtime_minutes INT DEFAULT 0,
    is_unplayed BOOLEAN AS (playtime_minutes = 0) STORED,
    last_sync DATETIME NULL,

    CONSTRAINT fk_library_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_library_game FOREIGN KEY (game_id) REFERENCES games(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_game (user_id, game_id)
);

CREATE TABLE suggestions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    game_id INT NOT NULL,
    mood VARCHAR(50) NULL, -- chill / tryhard / coop / etc
    source VARCHAR(50) NOT NULL, -- random, steam_library, mood_algo
    accepted BOOLEAN NULL, -- oui/non/null
    feedback TINYINT NULL, -- 1 like, -1 dislike, null = pas voté
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_suggestion_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_suggestion_game FOREIGN KEY (game_id) REFERENCES games(id) ON DELETE CASCADE
);
