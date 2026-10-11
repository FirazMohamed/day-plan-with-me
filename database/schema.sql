
CREATE TABLE category (
    category_id   INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE place (
    place_id       INT AUTO_INCREMENT PRIMARY KEY,
    category_id    INT NOT NULL,
    name           VARCHAR(100) NOT NULL,
    latitude       DECIMAL(9,6) NOT NULL,
    longitude      DECIMAL(9,6) NOT NULL,
    distance_km    DECIMAL(5,2) NOT NULL,
    description    TEXT NOT NULL,
    opening_hours  VARCHAR(100),
    verified_date  DATE,
    status         ENUM('active','inactive') NOT NULL DEFAULT 'active',
    FOREIGN KEY (category_id) REFERENCES category(category_id)
);

-- add travel_tips column to place table 
ALTER TABLE place ADD COLUMN travel_tips VARCHAR(255) NULL AFTER opening_hours;

CREATE TABLE administrator (
    admin_id       INT AUTO_INCREMENT PRIMARY KEY,
    username       VARCHAR(50) NOT NULL UNIQUE,
    password_hash  VARCHAR(255) NOT NULL
);

ALTER TABLE administrator
    ADD COLUMN failed_attempts INT NOT NULL DEFAULT 0,
    ADD COLUMN locked_until DATETIME NULL;

CREATE TABLE itinerary_session (
    session_id  VARCHAR(64) PRIMARY KEY,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE itinerary_item (
    item_id      INT AUTO_INCREMENT PRIMARY KEY,
    session_id   VARCHAR(64) NOT NULL,
    place_id     INT NOT NULL,
    order_index  INT NOT NULL,
    FOREIGN KEY (session_id) REFERENCES itinerary_session(session_id) ON DELETE CASCADE,
    FOREIGN KEY (place_id) REFERENCES place(place_id)
);

INSERT INTO category (category_name) VALUES
('Beach'), ('Religious/Heritage'), ('Historical Monument'),
('Nature'), ('Restaurant/Dining'), ('Local Culture/Market');

INSERT INTO place (category_id, name, latitude, longitude, distance_km, description, opening_hours, verified_date, status) VALUES
(1, 'Negombo Beach Park', 7.2378, 79.8401, 2.4,
 'A palm-lined public beach area good for walking, watching the sunset, and relaxing by the shore.',
 'Open 24 hours', '2026-08-01', 'active'),
(2, "St. Mary's Church, Grand Street", 7.2103, 79.8373, 2.0,
 'A large nineteenth-century Catholic church in the town centre, known for its painted ceiling and grand altar.',
 '6:00 AM - 6:00 PM', '2026-08-01', 'active'),
(3, 'Negombo Dutch Fort', 7.2086, 79.8317, 2.6,
 "The remains of a small seventeenth-century Dutch fort near the lagoon, reflecting the town's colonial history.",
 'Open 24 hours', '2026-08-01', 'active');
 
-- seed travel tips for the 3 starter places
UPDATE place SET travel_tips = 'Arrive early to get a good spot by the shore.' WHERE place_id = 1;
UPDATE place SET travel_tips = 'Dress modestly, as this is an active place of worship.' WHERE place_id = 2;
UPDATE place SET travel_tips = 'Best visited at sunset for photos of the ramparts.' WHERE place_id = 3;