USE clothing_rental;

INSERT INTO users (username, email, password_hash, role) VALUES
('admin', 'umuhozadiane2024@gmail.com', '$2y$10$zCK3opf01KBsWHTBmmaak.LWDhPF5W.yhLxHVqUWHXQ8CGj/Vjnh6', 'admin'),
('diane', 'diane@gmail.com', '$2y$10$tKe7fIqrT4.tS38fQIJLRutOvi/l9H8Lk8iDmaR.ka3MFYvYbYZzC', 'customer');

INSERT INTO outfits (name, size, color, rental_price, available, image_url) VALUES
('Ruby Evening Gown', 'M', 'Red', 45.00, FALSE, 'assets/images/outfit-1.jpg'),
('Royal Blue Dress', 'S', 'Blue', 38.50, FALSE, 'assets/images/outfit-2.jpg'),
('Plum Cocktail Dress', 'L', 'Purple', 52.00, TRUE, 'assets/images/outfit-3.jpg'),
('Classic Denim Dress', 'XL', 'Blue', 40.00, TRUE, 'assets/images/outfit-4.jpg');

INSERT INTO outfits (name, size, color, rental_price, available, image_url) VALUES
('Burgundy Tulle Ball Gown', 'M', 'Burgundy', 65.00, TRUE, 'assets/images/outfit-6.jpg'),
('Crimson Occasion Dress', 'S', 'Red', 48.00, TRUE, 'assets/images/outfit-8.jpg'),
('Wine Red Floral Gown', 'L', 'Burgundy', 72.00, TRUE, 'assets/images/outfit-9.jpg'),
('Rose Sequin Gala Gown', 'M', 'Pink', 80.00, TRUE, 'assets/images/outfit-10.jpg'),
('Midnight Black Ball Gown', 'L', 'Black', 68.00, TRUE, 'assets/images/outfit-11.jpg'),
('Black Evening Sheath', 'S', 'Black', 55.00, TRUE, 'assets/images/outfit-12.jpg'),
('Silver Sequin Evening Gown', 'M', 'Silver', 75.00, TRUE, 'assets/images/outfit-13.jpg'),
('Violet Sequin Formal Gown', 'M', 'Purple', 82.00, TRUE, 'assets/images/outfit-14.jpg');

INSERT INTO rentals (outfit_id, user_id, start_date, end_date, total, status) VALUES
(1, 2, '2026-12-01', '2026-12-03', 135.00, 'approved'),
(2, 2, '2026-12-10', '2026-12-12', 115.50, 'pending');

INSERT INTO payments (rental_id, amount, method, paid_at) VALUES
(1, 135.00, 'mobile_money', '2026-11-20 10:30:00');
