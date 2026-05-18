-- 最小改造索引脚本（请在低峰期执行）
USE `pets`;

ALTER TABLE `t_user`
  ADD UNIQUE KEY `uk_user_account` (`user_account`);

ALTER TABLE `t_admin`
  ADD UNIQUE KEY `uk_admin_account` (`admin_account`);

ALTER TABLE `t_order`
  ADD KEY `idx_order_user_id` (`user_id`);

ALTER TABLE `t_forum`
  ADD KEY `idx_forum_user_id` (`user_id`);

ALTER TABLE `t_logs`
  ADD KEY `idx_logs_admin_id` (`admin_id`);

ALTER TABLE `t_goods`
  ADD KEY `idx_goods_creat_time` (`creat_time`);

ALTER TABLE `t_pets`
  ADD KEY `idx_pets_creat_time` (`creat_time`);
