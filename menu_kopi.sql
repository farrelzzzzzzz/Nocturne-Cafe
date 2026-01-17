CREATE TABLE menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    kategori ENUM('minuman','makanan') NOT NULL,
    harga INT NOT NULL,
    deskripsi TEXT,
    gambar VARCHAR(255),
    stok INT NOT NULL DEFAULT 0
);
INSERT INTO menu (nama, kategori, harga, deskripsi, gambar, stok) VALUES
('Cappuccino Original', 'minuman', 25000, 'Kopi susu dengan foam lembut', 'cap.jpg', 20),
('Cappuccino Caramel', 'minuman', 27000, 'Cappuccino dengan caramel', 'cap_caramel.jpg', 15),
('Cappuccino Vanilla', 'minuman', 27000, 'Cappuccino rasa vanilla', 'cap_vanilla.jpg', 15),
('Cappuccino Hazelnut', 'minuman', 28000, 'Cappuccino rasa hazelnut', 'cap_hazelnut.jpg', 10),

('Latte Original', 'minuman', 28000, 'Kopi susu creamy', 'latte.jpg', 15),
('Latte Caramel', 'minuman', 30000, 'Latte dengan caramel', 'latte_caramel.jpg', 12),
('Latte Vanilla', 'minuman', 30000, 'Latte rasa vanilla', 'latte_vanilla.jpg', 12),
('Latte Hazelnut', 'minuman', 31000, 'Latte rasa hazelnut', 'latte_hazelnut.jpg', 10),

('Croissant Original', 'makanan', 22000, 'Roti panggang renyah', 'croissant.jpg', 10),
('Croissant Butter', 'makanan', 24000, 'Croissant dengan butter', 'croissant_butter.jpg', 8),
('Croissant Chocolate', 'makanan', 26000, 'Croissant isi coklat', 'croissant_choco.jpg', 7),
('Croissant Cheese', 'makanan', 26000, 'Croissant isi keju', 'croissant_cheese.jpg', 7),

('Brownies Original', 'makanan', 20000, 'Coklat lembut legit', 'brownies.jpg', 8),
('Brownies Chocolate', 'makanan', 22000, 'Brownies coklat pekat', 'brownies_choco.jpg', 7),
('Brownies Cheese', 'makanan', 23000, 'Brownies keju lembut', 'brownies_cheese.jpg', 6),
('Brownies Matcha', 'makanan', 23000, 'Brownies matcha lembut', 'brownies_matcha.jpg', 6);
