-- Script de migração para quem já possuía tabela transactions antiga sem usuários/categorias.
-- Faça backup do banco antes de executar.

START TRANSACTION;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    name VARCHAR(60) NOT NULL,
    type ENUM('entrada', 'saida') NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_user_category_type (user_id, name, type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE categories
    ADD CONSTRAINT fk_categories_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE;

ALTER TABLE transactions
    ADD COLUMN IF NOT EXISTS user_id INT UNSIGNED NULL,
    ADD COLUMN IF NOT EXISTS category_id INT UNSIGNED NULL,
    ADD COLUMN IF NOT EXISTS date DATE NULL,
    ADD COLUMN IF NOT EXISTS created_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP;

-- Crie um usuário inicial manualmente e copie o ID para @default_user_id.
-- Exemplo de hash: gere via PHP password_hash('123456', PASSWORD_ARGON2ID)
SET @default_user_id = 1;

UPDATE transactions
SET user_id = COALESCE(user_id, @default_user_id),
    date = COALESCE(date, STR_TO_DATE(created_at, '%Y-%m-%d'), CURDATE());

INSERT IGNORE INTO categories (user_id, name, type, created_at)
SELECT @default_user_id, COALESCE(category, 'Sem categoria'), type, NOW()
FROM transactions;

UPDATE transactions t
JOIN categories c
  ON c.user_id = t.user_id
 AND c.name = COALESCE(t.category, 'Sem categoria')
 AND c.type = t.type
SET t.category_id = c.id
WHERE t.category_id IS NULL;

ALTER TABLE transactions
    MODIFY user_id INT UNSIGNED NOT NULL,
    MODIFY date DATE NOT NULL;

ALTER TABLE transactions
    ADD CONSTRAINT fk_transactions_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    ADD CONSTRAINT fk_transactions_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL;

COMMIT;
