-- Skema database dashboard produk MJS Medan (database mjsmed97_mjs).
-- Impor lewat phpMyAdmin (tab Import) saat database masih kosong. BELUM diuji di server Anda. Target: MySQL 5.7+ / MariaDB 10.3+, InnoDB, utf8mb4.
-- Versi server Anda: MariaDB 10.11.20 (kompatibel).

CREATE TABLE users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(50)  NOT NULL UNIQUE,
  email         VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,              -- hasil password_hash(), bukan kata sandi asli
  role          ENUM('admin','editor') NOT NULL DEFAULT 'editor',
  is_active     TINYINT(1)   NOT NULL DEFAULT 1,
  last_login_at DATETIME     NULL,
  created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE login_attempts (                         -- pembatas percobaan login
  id           BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ip           VARCHAR(45) NOT NULL,
  username     VARCHAR(50) NOT NULL,
  attempted_at DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_ip_time (ip, attempted_at),
  KEY idx_user_time (username, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE categories (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  parent_id  INT UNSIGNED NULL,                       -- hierarki menu: Translucent/Multipurpose Soap > Soap Noodles/Soap Bars
  name       VARCHAR(100) NOT NULL,
  slug       VARCHAR(100) NOT NULL UNIQUE,
  sort_order INT NOT NULL DEFAULT 0,
  CONSTRAINT fk_categories_parent FOREIGN KEY (parent_id) REFERENCES categories(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE products (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id INT UNSIGNED NOT NULL,
  name        VARCHAR(190) NOT NULL,
  slug        VARCHAR(190) NOT NULL UNIQUE,
  tfm         VARCHAR(20)  NULL,
  tom         VARCHAR(20)  NULL,                      -- usulan tambahan (ada di nama produk saat ini)
  color       VARCHAR(60)  NULL,
  packing     VARCHAR(190) NULL,
  loadability VARCHAR(190) NULL,
  size        VARCHAR(190) NULL,                      -- usulan tambahan (dipakai produk Soap Bars saat ini)
  description TEXT         NULL,
  status      ENUM('draft','published') NOT NULL DEFAULT 'draft',
  show_home   TINYINT(1)   NOT NULL DEFAULT 0,        -- tampil di pratinjau beranda
  sort_order  INT NOT NULL DEFAULT 0,
  created_by  INT UNSIGNED NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_list (status, category_id, sort_order),
  CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id),
  CONSTRAINT fk_products_user FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE product_images (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  product_id INT UNSIGNED NOT NULL,
  file_path  VARCHAR(255) NOT NULL,                   -- mis. assets/img/products/produk1.png atau assets/uploads/products/xxxx.webp
  alt_text   VARCHAR(190) NULL,
  is_primary TINYINT(1) NOT NULL DEFAULT 0,
  sort_order INT NOT NULL DEFAULT 0,
  width      SMALLINT UNSIGNED NULL,
  height     SMALLINT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_product (product_id, sort_order),
  CONSTRAINT fk_images_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE password_resets (                        -- reset kata sandi lewat email (token sekali pakai)
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id    INT UNSIGNED NOT NULL,
  token_hash CHAR(64)     NOT NULL,                   -- hanya hash token yang disimpan, bukan tokennya
  expires_at DATETIME     NOT NULL,                   -- berlaku singkat (mis. 30 menit)
  used_at    DATETIME     NULL,
  ip         VARCHAR(45)  NULL,
  created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_token (token_hash),
  KEY idx_user (user_id),
  CONSTRAINT fk_reset_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE audit_log (                              -- riwayat perubahan sederhana
  id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id    INT UNSIGNED NULL,
  action     VARCHAR(40)  NOT NULL,
  entity     VARCHAR(40)  NOT NULL,
  entity_id  INT UNSIGNED NULL,
  detail     VARCHAR(255) NULL,
  ip         VARCHAR(45)  NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_entity (entity, entity_id),
  KEY idx_time (created_at),
  CONSTRAINT fk_audit_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO categories (id, parent_id, name, slug, sort_order) VALUES
  (1, NULL, 'Translucent Soap',  'translucent-soap',          1),
  (2, NULL, 'Multipurpose Soap', 'multipurpose-soap',         2),
  (3, 1,    'Soap Noodles',      'translucent-soap-noodles',  1),
  (4, 1,    'Soap Bars',         'translucent-soap-bars',     2),
  (5, 2,    'Soap Noodles',      'multipurpose-soap-noodles', 1),
  (6, 2,    'Soap Bars',         'multipurpose-soap-bars',    2);
-- Data 9 produk lama dimasukkan oleh skrip migrasi satu kali (Tahap 4), bukan di file ini.
