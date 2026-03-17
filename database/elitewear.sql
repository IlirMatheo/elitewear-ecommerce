CREATE DATABASE IF NOT EXISTS elitewear CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE elitewear;

DROP TABLE IF EXISTS cart_items;
DROP TABLE IF EXISTS cart;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS product_images;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS admins;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(180) NOT NULL,
    slug VARCHAR(180) NOT NULL UNIQUE,
    brand VARCHAR(120) NOT NULL,
    short_description VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    stock INT NOT NULL DEFAULT 0,
    image_url TEXT NOT NULL,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

CREATE TABLE product_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    image_url TEXT NOT NULL,
    CONSTRAINT fk_product_images_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    unit_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    CONSTRAINT fk_order_items_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_cart_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE cart_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cart_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    CONSTRAINT fk_cart_items_cart FOREIGN KEY (cart_id) REFERENCES cart(id) ON DELETE CASCADE,
    CONSTRAINT fk_cart_items_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

INSERT INTO admins (name, email, password_hash) VALUES
('Admin EliteWear', 'admin@elitewear.test', '$2y$12$bmaD.zst1P197H18yqEmGeWPOIMQeRLmAmutdhiYCBKpxilopbHri');

INSERT INTO categories (name, slug) VALUES
('Sneakers', 'sneakers'),
('Vêtements', 'vetements'),
('Montres', 'montres'),
('Accessoires', 'accessoires');

INSERT INTO products (category_id, name, slug, brand, short_description, description, price, stock, image_url, is_featured) VALUES
(1, 'Air Pulse Shadow', 'air-pulse-shadow', 'EliteMove', 'Sneaker urbaine premium en cuir et mesh.', 'Une sneaker premium pensée pour un look moderne et sportif. Semelle épaisse, confort élevé et identité visuelle forte pour une boutique haut de gamme.', 189.90, 14, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=1200&q=80', 1),
(1, 'Velocity Mono', 'velocity-mono', 'RunArchive', 'Sneaker noire minimaliste inspirée street-luxury.', 'Une silhouette sobre, puissante et facile à présenter dans un projet d examen avec un visuel fort.', 164.90, 18, 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?auto=format&fit=crop&w=1200&q=80', 1),
(2, 'Black Signature Hoodie', 'black-signature-hoodie', 'Noir Atelier', 'Hoodie premium coupe oversized.', 'Sweat à capuche premium, coton dense, style luxe urbain, parfait pour une homepage moderne.', 119.90, 22, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=1200&q=80', 1),
(2, 'Tailored Street Jacket', 'tailored-street-jacket', 'Maison Grid', 'Veste noire structurée, silhouette premium.', 'Une veste élégante à mi-chemin entre mode urbaine et tailoring contemporain.', 229.90, 8, 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=1200&q=80', 0),
(3, 'Chrono Obsidian', 'chrono-obsidian', 'Aurum Time', 'Montre noire acier et cadran profond.', 'Une montre premium pensée pour enrichir la diversité des catégories du site e-commerce.', 349.90, 10, 'https://images.unsplash.com/photo-1522312346375-d1a52e2b99b3?auto=format&fit=crop&w=1200&q=80', 1),
(3, 'Steel Horizon', 'steel-horizon', 'Aurum Time', 'Montre argentée au design épuré.', 'Montre élégante avec affichage minimaliste et bracelet acier.', 289.90, 12, 'https://images.unsplash.com/photo-1434056886845-dac89ffe9b56?auto=format&fit=crop&w=1200&q=80', 0),
(4, 'Leather Crossbody Prime', 'leather-crossbody-prime', 'Urban Class', 'Sac crossbody noir en cuir lisse.', 'Accessoire haut de gamme idéal pour donner une vraie identité fashion au projet.', 139.90, 16, 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?auto=format&fit=crop&w=1200&q=80', 1),
(4, 'Monogram Cap', 'monogram-cap', 'Noir Atelier', 'Casquette premium minimaliste.', 'Casquette noire premium avec broderie ton sur ton.', 54.90, 35, 'https://images.unsplash.com/photo-1521369909029-2afed882baee?auto=format&fit=crop&w=1200&q=80', 0),
(2, 'Essential White Tee', 'essential-white-tee', 'Maison Grid', 'T-shirt blanc premium coupe droite.', 'Basique premium pour compléter la catégorie vêtements.', 49.90, 40, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=1200&q=80', 0),
(1, 'Carbon Runner X', 'carbon-runner-x', 'RunArchive', 'Sneaker performance et lifestyle.', 'Sneaker hybride pensée pour le quotidien avec une silhouette futuriste.', 199.90, 11, 'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?auto=format&fit=crop&w=1200&q=80', 1);

INSERT INTO product_images (product_id, image_url) VALUES
(1, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=1200&q=80'),
(1, 'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?auto=format&fit=crop&w=1200&q=80'),
(1, 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?auto=format&fit=crop&w=1200&q=80'),
(2, 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?auto=format&fit=crop&w=1200&q=80'),
(2, 'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?auto=format&fit=crop&w=1200&q=80'),
(3, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=1200&q=80'),
(4, 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=1200&q=80'),
(5, 'https://images.unsplash.com/photo-1522312346375-d1a52e2b99b3?auto=format&fit=crop&w=1200&q=80'),
(6, 'https://images.unsplash.com/photo-1434056886845-dac89ffe9b56?auto=format&fit=crop&w=1200&q=80'),
(7, 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?auto=format&fit=crop&w=1200&q=80'),
(8, 'https://images.unsplash.com/photo-1521369909029-2afed882baee?auto=format&fit=crop&w=1200&q=80'),
(9, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=1200&q=80'),
(10, 'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?auto=format&fit=crop&w=1200&q=80');