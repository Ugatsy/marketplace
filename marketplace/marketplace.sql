/*
 Navicat Premium Data Transfer

 Source Server         : Localhost
 Source Server Type    : MySQL
 Source Server Version : 100432 (10.4.32-MariaDB)
 Source Host           : localhost:3306
 Source Schema         : marketplace

 Target Server Type    : MySQL
 Target Server Version : 100432 (10.4.32-MariaDB)
 File Encoding         : 65001

 Date: 10/12/2025 07:27:52
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for audit_log
-- ----------------------------
DROP TABLE IF EXISTS `audit_log`;
CREATE TABLE `audit_log`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NULL DEFAULT NULL,
  `action` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `table_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `record_id` int NULL DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NULL,
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `user_id`(`user_id` ASC) USING BTREE,
  CONSTRAINT `audit_log_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = 'Records all major user and admin actions' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of audit_log
-- ----------------------------

-- ----------------------------
-- Table structure for deposit_transactions
-- ----------------------------
DROP TABLE IF EXISTS `deposit_transactions`;
CREATE TABLE `deposit_transactions`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `type` enum('deposit','withdrawal') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(10, 2) NOT NULL,
  `payment_method` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `status` enum('pending','completed','rejected') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `transaction_ref` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `processed_by_admin_id` int NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `user_id`(`user_id` ASC) USING BTREE,
  INDEX `processed_by_admin_id`(`processed_by_admin_id` ASC) USING BTREE,
  CONSTRAINT `deposit_transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `deposit_transactions_ibfk_2` FOREIGN KEY (`processed_by_admin_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 10 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = 'Records all deposits and withdrawals' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of deposit_transactions
-- ----------------------------
INSERT INTO `deposit_transactions` VALUES (7, 6, 'deposit', 10000.00, 'crypto', 'completed', NULL, NULL, '2025-12-08 18:05:41', '2025-12-08 18:05:41');
INSERT INTO `deposit_transactions` VALUES (8, 5, 'deposit', 10000.00, 'crypto', 'completed', NULL, NULL, '2025-12-08 18:05:55', '2025-12-08 18:05:55');
INSERT INTO `deposit_transactions` VALUES (9, 1, 'deposit', 500.00, 'manual', 'completed', NULL, NULL, '2025-12-09 19:33:33', '2025-12-09 19:33:33');

-- ----------------------------
-- Table structure for disputes
-- ----------------------------
DROP TABLE IF EXISTS `disputes`;
CREATE TABLE `disputes`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `reporter_id` int NOT NULL COMMENT 'user who filed the dispute (buyer or seller)',
  `reason` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `status` enum('open','resolved_buyer','resolved_seller','closed') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `resolution` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL COMMENT 'admin notes on the resolution',
  `resolved_by_admin_id` int NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp,
  `resolved_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `order_id`(`order_id` ASC) USING BTREE,
  INDEX `reporter_id`(`reporter_id` ASC) USING BTREE,
  INDEX `resolved_by_admin_id`(`resolved_by_admin_id` ASC) USING BTREE,
  CONSTRAINT `disputes_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `disputes_ibfk_2` FOREIGN KEY (`reporter_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `disputes_ibfk_3` FOREIGN KEY (`resolved_by_admin_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = 'Records item disputes/reports' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of disputes
-- ----------------------------

-- ----------------------------
-- Table structure for frozen_collateral
-- ----------------------------
DROP TABLE IF EXISTS `frozen_collateral`;
CREATE TABLE `frozen_collateral`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL COMMENT 'The user who owns the funds (seller for collateral, buyer for escrow)',
  `item_id` int NULL DEFAULT NULL COMMENT 'ID of the item this collateral is for (seller)',
  `order_id` int NULL DEFAULT NULL COMMENT 'ID of the order this escrow is for (buyer)',
  `amount` decimal(10, 2) NOT NULL,
  `purpose` enum('item_collateral','order_escrow') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('frozen','released','transferred','slashed') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'frozen',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp,
  `released_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `user_id`(`user_id` ASC) USING BTREE,
  INDEX `item_id`(`item_id` ASC) USING BTREE,
  INDEX `order_id`(`order_id` ASC) USING BTREE,
  CONSTRAINT `frozen_collateral_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `frozen_collateral_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `frozen_collateral_ibfk_3` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 8 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = 'Tracks funds that are temporarily held' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of frozen_collateral
-- ----------------------------
INSERT INTO `frozen_collateral` VALUES (4, 6, 7, NULL, 150.00, 'item_collateral', 'frozen', '2025-12-08 18:06:29', NULL);
INSERT INTO `frozen_collateral` VALUES (5, 6, 8, NULL, 180.00, 'item_collateral', 'frozen', '2025-12-08 18:09:00', NULL);
INSERT INTO `frozen_collateral` VALUES (6, 6, 9, NULL, 210.00, 'item_collateral', 'frozen', '2025-12-08 18:15:42', NULL);
INSERT INTO `frozen_collateral` VALUES (7, 1, 10, NULL, 600.00, 'item_collateral', 'released', '2025-12-09 20:34:18', '2025-12-09 20:34:51');

-- ----------------------------
-- Table structure for items
-- ----------------------------
DROP TABLE IF EXISTS `items`;
CREATE TABLE `items`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `seller_id` int NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `price` decimal(10, 2) NOT NULL,
  `required_collateral` decimal(10, 2) NOT NULL COMMENT '30% of price, frozen from seller security_deposit',
  `category` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `status` enum('active','sold','removed') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `seller_id`(`seller_id` ASC) USING BTREE,
  INDEX `status`(`status` ASC) USING BTREE,
  INDEX `category`(`category` ASC) USING BTREE,
  CONSTRAINT `items_ibfk_1` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 11 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = 'Marketplace items/listings' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of items
-- ----------------------------
INSERT INTO `items` VALUES (7, 6, 'Mouse', 'fast', 500.00, 150.00, 'Electronics', '', '2025-12-08 18:06:29', '2025-12-08 18:13:23');
INSERT INTO `items` VALUES (8, 6, 'Keyboard', 'keyless', 600.00, 180.00, 'Electronics', '', '2025-12-08 18:09:00', '2025-12-08 18:13:09');
INSERT INTO `items` VALUES (9, 6, 'Monitor', 'wide', 700.00, 210.00, 'Electronics', '', '2025-12-08 18:15:42', '2025-12-08 18:16:26');
INSERT INTO `items` VALUES (10, 1, 'Casing', 'case', 600.00, 600.00, 'Items', 'removed', '2025-12-09 20:34:18', '2025-12-09 20:34:51');

-- ----------------------------
-- Table structure for orders
-- ----------------------------
DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `item_id` int NOT NULL,
  `buyer_id` int NOT NULL,
  `seller_id` int NOT NULL,
  `amount` decimal(10, 2) NOT NULL COMMENT 'The price of the item',
  `status` enum('pending','completed','disputed','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending' COMMENT 'pending: in escrow, completed: funds released, disputed: admin review, cancelled: funds refunded',
  `proof_file` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `buyer_inactivity_reported` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0: no report, 1: reported (by seller)',
  `completed_by_admin_id` int NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp ON UPDATE CURRENT_TIMESTAMP,
  `seller_reported_at` timestamp NULL DEFAULT NULL,
  `admin_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `proof_uploaded_at` datetime NULL DEFAULT NULL,
  `buyer_reported_at` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `item_id_UNIQUE`(`item_id` ASC) USING BTREE,
  INDEX `buyer_id`(`buyer_id` ASC) USING BTREE,
  INDEX `seller_id`(`seller_id` ASC) USING BTREE,
  INDEX `completed_by_admin_id`(`completed_by_admin_id` ASC) USING BTREE,
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`buyer_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `orders_ibfk_4` FOREIGN KEY (`completed_by_admin_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 22 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = 'Records all successful purchases/orders' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of orders
-- ----------------------------
INSERT INTO `orders` VALUES (19, 8, 5, 6, 600.00, 'pending', NULL, 0, NULL, '2025-12-08 18:13:09', '2025-12-08 19:12:44', NULL, NULL, NULL, '2025-12-08 19:12:44');
INSERT INTO `orders` VALUES (20, 7, 5, 6, 500.00, 'pending', 'proof_20_1765190732.jpg', 0, NULL, '2025-12-08 18:13:23', '2025-12-08 19:12:23', NULL, NULL, '2025-12-08 18:45:32', '2025-12-08 19:12:23');
INSERT INTO `orders` VALUES (21, 9, 5, 6, 700.00, 'pending', 'proof_21_1765190670.jpg', 0, NULL, '2025-12-08 18:16:26', '2025-12-08 19:06:52', '2025-12-08 18:50:42', NULL, '2025-12-08 18:44:30', '2025-12-08 19:06:52');

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `security_deposit` decimal(10, 2) NOT NULL DEFAULT 0.00 COMMENT 'The user\'s available funds/wallet balance',
  `trust_score` int NOT NULL DEFAULT 100 COMMENT 'Reputation score, 0-100',
  `account_status` enum('active','banned','suspended') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `last_login` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `username`(`username` ASC) USING BTREE,
  UNIQUE INDEX `email`(`email` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 7 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = 'User account information' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of users
-- ----------------------------
INSERT INTO `users` VALUES (1, 'admin_user', 'admin@example.com', '$2y$10$UiijbUOvhOPx1uD3/a92j.qp9kjhdmqBTwn35isfGT6eGOhC00HRi', 'Admin User', 1020.00, 100, 'active', 1, '2025-12-10 06:49:49', '2025-12-02 00:29:50', '2025-12-10 06:49:49');
INSERT INTO `users` VALUES (2, 'buyer1', 'buyer1@example.com', '$2y$10$UiijbUOvhOPx1uD3/a92j.qp9kjhdmqBTwn35isfGT6eGOhC00HRi', 'Charles', 325.00, 100, 'active', 0, '2025-12-08 16:06:36', '2025-12-02 00:29:55', '2025-12-08 16:06:36');
INSERT INTO `users` VALUES (3, 'seller2', 'seller2@example.com', '$2y$10$UiijbUOvhOPx1uD3/a92j.qp9kjhdmqBTwn35isfGT6eGOhC00HRi', 'Abby Gail', 10500.00, 100, 'active', 0, '2025-12-08 15:00:50', '2025-12-02 00:30:00', '2025-12-08 15:59:16');
INSERT INTO `users` VALUES (4, 'jameson', 'jameson@email.com', '$2y$10$UiijbUOvhOPx1uD3/a92j.qp9kjhdmqBTwn35isfGT6eGOhC00HRi', 'Jameson Valera', 9750.00, 100, 'active', 0, '2025-12-08 16:52:41', '2025-12-03 22:23:55', '2025-12-08 16:52:41');
INSERT INTO `users` VALUES (5, 'Buyer', 'buyer@example.com', '$2y$10$YPb6UlONtVVMo5Yx2jA9z.pQW/1dkm5wHQCERrH0nQ6t7JATPc73i', 'Buyer', 8200.00, 100, 'active', 0, '2025-12-09 16:15:04', '2025-12-08 18:04:08', '2025-12-09 16:15:04');
INSERT INTO `users` VALUES (6, 'seller', 'seller@example.com', '$2y$10$JmfJuTQRP/rnxJkJEbEcU.hl.0rjjYy6T4K2WcZ1374QeOFACtNuS', 'Seller', 9460.00, 100, 'active', 0, '2025-12-09 16:12:24', '2025-12-08 18:04:39', '2025-12-09 16:12:24');

SET FOREIGN_KEY_CHECKS = 1;
