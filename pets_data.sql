USE `pets`;

-- 医生示例数据
INSERT INTO `t_doctor` (`doctor_name`, `doctor_sex`, `doctor_profile`, `img_src`, `creat_time`, `update_time`) VALUES
('张医生', '男', '从事宠物医疗工作10年，擅长犬猫内科疾病诊治', 'doctor1.jpg', NOW(), NOW()),
('李医生', '女', '专注宠物外科手术，拥有丰富的临床经验', 'doctor2.jpg', NOW(), NOW()),
('王医生', '男', '宠物皮肤病专家，对各类皮肤疾病有深入研究', 'doctor3.jpg', NOW(), NOW());

-- 宠物示例数据
INSERT INTO `t_pets` (`pets_name`, `pets_breed`, `pets_sex`, `pets_age`, `pets_price`, `img_src`, `creat_time`) VALUES
('小金', '金毛寻回犬', '公', '3个月', 3500.00, 'pet1.jpg', NOW()),
('咪咪', '英国短毛猫', '母', '2个月', 2800.00, 'pet2.jpg', NOW()),
('豆豆', '柴犬', '公', '4个月', 4200.00, 'pet3.jpg', NOW()),
('布丁', '布偶猫', '母', '3个月', 5500.00, 'pet4.jpg', NOW());

-- 商品示例数据
INSERT INTO `t_goods` (`goods_name`, `goods_price`, `img_src`, `creat_time`) VALUES
('宠物粮食（狗粮5kg）', 128.00, 'goods1.jpg', NOW()),
('宠物玩具套装', 45.00, 'goods2.jpg', NOW()),
('宠物牵引绳', 35.00, 'goods3.jpg', NOW()),
('猫砂10L', 58.00, 'goods4.jpg', NOW()),
('宠物洗澡液', 39.00, 'goods5.jpg', NOW());

-- 相册示例数据
INSERT INTO `t_photos` (`img_src`, `photo_title`, `breed_name`, `breed_group`, `creat_time`) VALUES
('dog4.jpg', '赤柴豆柴幼犬', '柴犬', '柴犬', NOW()),
('dog5.jpg', '黑豆柴幼犬', '柴犬', '柴犬', NOW()),
('dog6.png', '白柴幼犬', '柴犬', '柴犬', NOW()),
('dog8.jpg', '咖啡色边牧', '边境牧羊犬', '边境牧羊犬', NOW()),
('dog9.jpg', '咖啡色边牧', '边境牧羊犬', '边境牧羊犬', NOW()),
('dog10.jpg', '咖啡色边牧', '边境牧羊犬', '边境牧羊犬', NOW()),
('dog12.jpg', '拉布拉多犬', '拉布拉多', '拉布拉多', NOW()),
('dog13.jpg', '拉布拉多犬', '拉布拉多', '拉布拉多', NOW()),
('dog14.jpg', '拉布拉多犬', '拉布拉多', '拉布拉多', NOW());
