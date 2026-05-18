ALTER TABLE `t_order`
ADD COLUMN `order_status` varchar(20) NOT NULL DEFAULT 'pending' AFTER `order_price`;

UPDATE `t_order`
SET `order_status` = 'paid'
WHERE `order_status` IS NULL OR `order_status` = '';
