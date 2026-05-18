-- 宠物之家数据库重建脚本
-- 根据项目代码推断生成

CREATE DATABASE IF NOT EXISTS `pets` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `pets`;

-- 用户表
CREATE TABLE `t_user` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_name` varchar(50) DEFAULT NULL,
  `user_sex` varchar(10) DEFAULT NULL,
  `user_email` varchar(100) DEFAULT NULL,
  `user_phone` varchar(20) DEFAULT NULL,
  `user_account` varchar(50) DEFAULT NULL,
  `user_pwd` varchar(100) DEFAULT NULL,
  `rcharge_pwd` varchar(100) DEFAULT NULL,
  `user_balance` decimal(10,2) DEFAULT '0.00',
  `update_time` datetime DEFAULT NULL,
  `creat_time` datetime DEFAULT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 管理员表
CREATE TABLE `t_admin` (
  `admin_id` int(11) NOT NULL AUTO_INCREMENT,
  `admin_name` varchar(50) DEFAULT NULL,
  `admin_account` varchar(50) DEFAULT NULL,
  `admin_pwd` varchar(100) DEFAULT NULL,
  `creat_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  PRIMARY KEY (`admin_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 医生表
CREATE TABLE `t_doctor` (
  `doctor_id` int(11) NOT NULL AUTO_INCREMENT,
  `doctor_name` varchar(50) DEFAULT NULL,
  `doctor_sex` varchar(10) DEFAULT NULL,
  `doctor_profile` text DEFAULT NULL,
  `img_src` varchar(200) DEFAULT NULL,
  `creat_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  PRIMARY KEY (`doctor_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 宠物表
CREATE TABLE `t_pets` (
  `pets_id` int(11) NOT NULL AUTO_INCREMENT,
  `pets_name` varchar(50) DEFAULT NULL,
  `pets_breed` varchar(50) DEFAULT NULL,
  `pets_sex` varchar(10) DEFAULT NULL,
  `pets_age` varchar(20) DEFAULT NULL,
  `pets_price` decimal(10,2) DEFAULT NULL,
  `img_src` varchar(200) DEFAULT NULL,
  `creat_time` datetime DEFAULT NULL,
  PRIMARY KEY (`pets_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 商品表
CREATE TABLE `t_goods` (
  `goods_id` int(11) NOT NULL AUTO_INCREMENT,
  `goods_name` varchar(100) DEFAULT NULL,
  `goods_price` decimal(10,2) DEFAULT NULL,
  `img_src` varchar(200) DEFAULT NULL,
  `creat_time` datetime DEFAULT NULL,
  PRIMARY KEY (`goods_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 订单表
CREATE TABLE `t_order` (
  `order_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `goods_id` int(11) DEFAULT NULL,
  `goods_name` varchar(100) DEFAULT NULL,
  `order_price` decimal(10,2) DEFAULT NULL,
  `order_status` varchar(20) DEFAULT 'pending',
  `creat_time` datetime DEFAULT NULL,
  PRIMARY KEY (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 论坛表
CREATE TABLE `t_forum` (
  `forum_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `forum_title` varchar(200) DEFAULT NULL,
  `forum_content` text DEFAULT NULL,
  `creat_time` datetime DEFAULT NULL,
  PRIMARY KEY (`forum_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 相册表
CREATE TABLE `t_photos` (
  `photos_id` int(11) NOT NULL AUTO_INCREMENT,
  `img_src` varchar(200) DEFAULT NULL,
  `photo_title` varchar(100) DEFAULT NULL,
  `breed_name` varchar(50) DEFAULT NULL,
  `breed_group` varchar(50) DEFAULT NULL,
  `creat_time` datetime DEFAULT NULL,
  PRIMARY KEY (`photos_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 日志表
CREATE TABLE `t_logs` (
  `logs_id` int(11) NOT NULL AUTO_INCREMENT,
  `admin_id` int(11) DEFAULT NULL,
  `play_msg` varchar(200) DEFAULT NULL,
  `beuser_name` varchar(100) DEFAULT NULL,
  `creat_time` datetime DEFAULT NULL,
  PRIMARY KEY (`logs_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 初始管理员账号（账号：admin 密码：admin123）
INSERT INTO `t_admin` (`admin_name`, `admin_account`, `admin_pwd`, `creat_time`, `update_time`)
VALUES ('管理员', 'admin', 'admin123', NOW(), NOW());

-- 测试用户账号（账号：test 密码：123456）
INSERT INTO `t_user` (`user_name`, `user_sex`, `user_account`, `user_pwd`, `rcharge_pwd`, `user_balance`, `creat_time`, `update_time`)
VALUES ('测试用户', '男', 'test', '123456', '123456', 0.00, NOW(), NOW());
