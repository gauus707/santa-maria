-- ══════════════════════════════════════════════════════════════
--  TIENDA HERBAL SANTA MARIA — Schema MySQL
--  Ejecutar en: phpMyAdmin o MySQL CLI
--  Comando: mysql -u root -p santa_maria < schema.sql
-- ══════════════════════════════════════════════════════════════

CREATE DATABASE IF NOT EXISTS santa_maria
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE santa_maria;

-- ── Usuarios ───────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS users (
  id         INT          AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(100) NOT NULL,
  email      VARCHAR(150) NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,
  phone      VARCHAR(25)  DEFAULT NULL,
  address    TEXT         DEFAULT NULL,
  city       VARCHAR(100) DEFAULT NULL,
  role       ENUM('customer','admin') NOT NULL DEFAULT 'customer',
  avatar     VARCHAR(255) DEFAULT NULL,
  created_at DATETIME     NOT NULL,
  updated_at DATETIME     DEFAULT NULL,
  INDEX idx_email (email),
  INDEX idx_role  (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Recuperación de contraseñas ────────────────────────────────
CREATE TABLE IF NOT EXISTS password_resets (
  id         INT          AUTO_INCREMENT PRIMARY KEY,
  email      VARCHAR(150) NOT NULL,
  token      VARCHAR(64)  NOT NULL,
  expires_at DATETIME     NOT NULL,
  created_at DATETIME     DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_token (token),
  INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Categorías de productos ────────────────────────────────────
CREATE TABLE IF NOT EXISTS categories (
  id          INT          AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(100) NOT NULL,
  slug        VARCHAR(120) NOT NULL UNIQUE,
  description TEXT         DEFAULT NULL,
  image_url   VARCHAR(255) DEFAULT NULL,
  created_at  DATETIME     DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uk_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Productos ──────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS products (
  id          INT            AUTO_INCREMENT PRIMARY KEY,
  category_id INT            NOT NULL,
  name        VARCHAR(150)   NOT NULL,
  slug        VARCHAR(200)   NOT NULL UNIQUE,
  description TEXT           DEFAULT NULL,
  properties  TEXT           DEFAULT NULL   COMMENT 'Propiedades medicinales',
  usage_guide TEXT           DEFAULT NULL   COMMENT 'Modo de uso recomendado',
  price       DECIMAL(10,2)  NOT NULL,
  stock       INT            NOT NULL DEFAULT 0,
  indima_cert TINYINT(1)     NOT NULL DEFAULT 0 COMMENT '1=Certificado INDIMA',
  image_url   VARCHAR(255)   DEFAULT NULL,
  images      TEXT           DEFAULT NULL   COMMENT 'JSON array de URLs adicionales',
  is_active   TINYINT(1)     NOT NULL DEFAULT 1,
  created_at  DATETIME       NOT NULL,
  updated_at  DATETIME       DEFAULT NULL,
  UNIQUE KEY uk_slug (slug),
  INDEX idx_category  (category_id),
  INDEX idx_active    (is_active),
  INDEX idx_indima    (indima_cert),
  INDEX idx_price     (price),
  FULLTEXT ft_search  (name, description, properties),
  CONSTRAINT fk_product_category
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Ítems del carrito ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS cart_items (
  id         INT      AUTO_INCREMENT PRIMARY KEY,
  user_id    INT      NOT NULL,
  product_id INT      NOT NULL,
  quantity   INT      NOT NULL DEFAULT 1,
  added_at   DATETIME DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uk_user_product (user_id, product_id),
  INDEX idx_user (user_id),
  CONSTRAINT fk_cart_user    FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE CASCADE,
  CONSTRAINT fk_cart_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Pedidos ────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS orders (
  id               INT           AUTO_INCREMENT PRIMARY KEY,
  user_id          INT           NOT NULL,
  status           ENUM('pending','paid','preparing','shipped','delivered','cancelled')
                   NOT NULL DEFAULT 'pending',
  subtotal         DECIMAL(12,2) NOT NULL,
  shipping         DECIMAL(10,2) NOT NULL DEFAULT 0,
  total            DECIMAL(12,2) NOT NULL,
  shipping_name    VARCHAR(100)  DEFAULT NULL,
  shipping_phone   VARCHAR(25)   DEFAULT NULL,
  shipping_address TEXT          DEFAULT NULL,
  shipping_city    VARCHAR(100)  DEFAULT NULL,
  payment_method   VARCHAR(50)   DEFAULT NULL,
  payment_id       VARCHAR(100)  DEFAULT NULL  COMMENT 'ID de MercadoPago',
  tracking_code    VARCHAR(100)  DEFAULT NULL,
  notes            TEXT          DEFAULT NULL,
  created_at       DATETIME      NOT NULL,
  updated_at       DATETIME      DEFAULT NULL,
  INDEX idx_user   (user_id),
  INDEX idx_status (status),
  INDEX idx_date   (created_at),
  CONSTRAINT fk_order_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Ítems de pedido ────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS order_items (
  id         INT           AUTO_INCREMENT PRIMARY KEY,
  order_id   INT           NOT NULL,
  product_id INT           NOT NULL,
  quantity   INT           NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL,
  INDEX idx_order   (order_id),
  INDEX idx_product (product_id),
  CONSTRAINT fk_item_order   FOREIGN KEY (order_id)   REFERENCES orders(id)   ON DELETE CASCADE,
  CONSTRAINT fk_item_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Suscripciones Kit Bienestar ────────────────────────────────
CREATE TABLE IF NOT EXISTS subscriptions (
  id           INT     AUTO_INCREMENT PRIMARY KEY,
  user_id      INT     NOT NULL,
  plan         VARCHAR(50)    DEFAULT 'basic',
  status       ENUM('active','paused','cancelled') DEFAULT 'active',
  preferences  TEXT           DEFAULT NULL COMMENT 'JSON de preferencias de productos',
  next_billing DATE           DEFAULT NULL,
  mp_sub_id    VARCHAR(100)   DEFAULT NULL COMMENT 'ID de suscripción MercadoPago',
  created_at   DATETIME       DEFAULT CURRENT_TIMESTAMP,
  updated_at   DATETIME       DEFAULT NULL,
  INDEX idx_user   (user_id),
  INDEX idx_status (status),
  CONSTRAINT fk_sub_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Artículos del blog herbal ──────────────────────────────────
CREATE TABLE IF NOT EXISTS blog_posts (
  id           INT          AUTO_INCREMENT PRIMARY KEY,
  author_id    INT          NOT NULL,
  title        VARCHAR(200) NOT NULL,
  slug         VARCHAR(220) NOT NULL UNIQUE,
  excerpt      TEXT         DEFAULT NULL,
  content      LONGTEXT     DEFAULT NULL,
  image_url    VARCHAR(255) DEFAULT NULL,
  tags         VARCHAR(255) DEFAULT NULL COMMENT 'CSV de etiquetas',
  is_published TINYINT(1)   NOT NULL DEFAULT 0,
  published_at DATETIME     DEFAULT NULL,
  created_at   DATETIME     DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uk_slug (slug),
  INDEX idx_author    (author_id),
  INDEX idx_published (is_published, published_at),
  CONSTRAINT fk_blog_author FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Favoritos ──────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS favorites (
  id         INT      AUTO_INCREMENT PRIMARY KEY,
  user_id    INT      NOT NULL,
  product_id INT      NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uk_user_product (user_id, product_id),
  CONSTRAINT fk_fav_user    FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE CASCADE,
  CONSTRAINT fk_fav_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ══════════════════════════════════════════════════════════════
--  DATOS DE EJEMPLO (SEED)
-- ══════════════════════════════════════════════════════════════

-- Usuario administrador (contraseña: Admin2026!)
INSERT INTO users (name, email, password, role, created_at) VALUES
('Administrador', 'admin@santamariaherbal.co',
 '$2y$12$LKAb/uUcMQe3vEfViqGrGOkMikmBHfnRikHqQVr9h.gSmtDajLLVO',
 'admin', NOW());

-- Usuario de prueba (contraseña: Cliente2026!)
INSERT INTO users (name, email, password, phone, role, created_at) VALUES
('María López', 'cliente@demo.com',
 '$2y$12$8Qp5yfF.fkVQTiVz.Cg3AuzGOaENR/a8y4nEYQH3xJ.V6aDFNRiq',
 '3001234567', 'customer', NOW());

-- Categorías
INSERT INTO categories (name, slug, description, created_at) VALUES
('Tés e Infusiones',    'tes-infusiones',    'Mezclas herbales para bienestar y relajación.', NOW()),
('Aceites Esenciales',  'aceites-esenciales','Aceites naturales para aromaterapia y cuidado.', NOW()),
('Suplementos',         'suplementos',       'Cápsulas y tinturas con extractos de plantas.', NOW()),
('Cosméticos Naturales','cosmeticos',        'Cremas, jabones y productos de belleza orgánicos.', NOW()),
('Plantas Secas',       'plantas-secas',     'Hierbas secas certificadas para uso medicinal.', NOW());

-- Productos de ejemplo
INSERT INTO products (category_id, name, slug, description, properties, usage_guide, price, stock, indima_cert, image_url, is_active, created_at) VALUES
(1, 'Té de Manzanilla Premium', 'te-manzanilla-premium',
 'Infusión de manzanilla 100% orgánica cultivada en los Andes colombianos.',
 'Relajante, digestiva, antiinflamatoria. Rica en apigenina y flavonoides.',
 'Infundir 1 bolsita en agua caliente (90°C) por 5 minutos. 2-3 tazas al día.',
 18900, 50, 1, NULL, 1, NOW()),

(1, 'Mezcla Relajante Noche', 'mezcla-relajante-noche',
 'Combinación de valeriana, pasiflora y lúpulo para el descanso profundo.',
 'Sedante suave, ansiolítica, favorece el sueño natural sin dependencia.',
 'Una cucharada en agua caliente antes de dormir. No consumir con alcohol.',
 24500, 35, 1, NULL, 1, NOW()),

(2, 'Aceite Esencial de Lavanda', 'aceite-esencial-lavanda',
 'Aceite esencial puro de lavanda angustifolia, destilado por arrastre de vapor.',
 'Calmante, antiséptica, cicatrizante. Ideal para aromaterapia y masajes.',
 '3-5 gotas en difusor o diluido al 2% en aceite portador para masajes.',
 35000, 28, 1, NULL, 1, NOW()),

(3, 'Tintura de Equinácea', 'tintura-echinacea',
 'Extracto hidroalcohólico de raíz de equinácea purpúrea al 40%.',
 'Inmunoestimulante, antiinflamatoria, antiviral. Refuerza las defensas naturales.',
 '30 gotas en agua 3 veces al día. Ciclos de 8 semanas máximo.',
 28000, 20, 1, NULL, 1, NOW()),

(4, 'Jabón de Caléndula y Aloe', 'jabon-calendula-aloe',
 'Jabón artesanal elaborado con flores de caléndula y gel de aloe vera fresco.',
 'Cicatrizante, hidratante, suavizante. Apto para pieles sensibles.',
 'Uso diario como jabón de manos y cuerpo. Conservar en lugar fresco.',
 15000, 60, 0, NULL, 1, NOW()),

(5, 'Hipérico (Hierba de San Juan)', 'hiperico-hierba-san-juan',
 'Hierba seca de Hypericum perforatum certificada INDIMA para infusiones.',
 'Antidepresiva suave, analgésica, cicatrizante externa.',
 'Infusión: 1 cucharada en 200ml agua caliente, 10 min. Hasta 3 tazas al día.',
 12500, 40, 1, NULL, 1, NOW());
