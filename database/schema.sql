CREATE TABLE members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    join_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    kills INT DEFAULT 0,
    wins INT DEFAULT 0,
    score INT DEFAULT 0
);

CREATE TABLE tournaments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    date DATETIME NOT NULL,
    location VARCHAR(100),
    description TEXT
);

CREATE TABLE leaderboard (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    kills INT DEFAULT 0,
    wins INT DEFAULT 0,
    score INT DEFAULT 0,
    FOREIGN KEY (member_id) REFERENCES members(id)
);