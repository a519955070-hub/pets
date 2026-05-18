<?php
namespace app\common\service;

use app\common\model\Order;
use think\Db;

class OrderService
{
    private static $statusColumnExists = null;
    private static $duplicateWindowSeconds = 20;
    private static $statusTransitionMap = [
        'pending' => ['paid', 'cancelled'],
        'paid' => [],
        'cancelled' => [],
    ];

    public static function hasStatusColumn()
    {
        if (self::$statusColumnExists !== null) {
            return self::$statusColumnExists;
        }

        try {
            $columns = Db::query("SHOW COLUMNS FROM `t_order` LIKE 'order_status'");
            self::$statusColumnExists = !empty($columns);
        } catch (\Exception $e) {
            self::$statusColumnExists = false;
        }

        return self::$statusColumnExists;
    }

    public function createOrder($userId, $goodsId, $goodsName, $orderPrice)
    {
        if (empty($userId)) {
            return ['ok' => false, 'message' => 'Please login first', 'errorCode' => 'AUTH_REQUIRED'];
        }

        $recentOrder = $this->findRecentDuplicateOrder($userId, $goodsId, $goodsName, $orderPrice);
        if ($recentOrder instanceof Order) {
            return [
                'ok' => true,
                'message' => 'Duplicate submit detected, using recent order',
                'orderId' => (int) $recentOrder->getData('order_id'),
                'idempotent' => true,
            ];
        }

        $order = new Order();
        $order->user_id = (int) $userId;
        $order->goods_id = (int) $goodsId;
        $order->goods_name = (string) $goodsName;
        $order->order_price = $orderPrice;
        if (self::hasStatusColumn()) {
            $order->order_status = 'pending';
        }
        $order->creat_time = date('Y-m-d H:i:s');

        if ($order->save()) {
            return [
                'ok' => true,
                'message' => 'Order created successfully',
                'orderId' => (int) $order->getData('order_id'),
                'idempotent' => false,
            ];
        }

        return ['ok' => false, 'message' => 'Create order failed', 'errorCode' => 'ORDER_CREATE_FAILED'];
    }

    private function findRecentDuplicateOrder($userId, $goodsId, $goodsName, $orderPrice)
    {
        $cutoff = date('Y-m-d H:i:s', time() - self::$duplicateWindowSeconds);
        $query = Order::where('user_id', (int) $userId)
            ->where('goods_id', (int) $goodsId)
            ->where('goods_name', (string) $goodsName)
            ->where('order_price', (float) $orderPrice)
            ->where('creat_time', '>=', $cutoff);

        if (self::hasStatusColumn()) {
            $query->where('order_status', 'pending');
        }

        return $query->order('order_id desc')->find();
    }

    public static function normalizeStatus($status)
    {
        $value = strtolower(trim((string) $status));
        if ($value === '') {
            return 'pending';
        }

        if (!array_key_exists($value, self::$statusTransitionMap)) {
            return 'pending';
        }

        return $value;
    }

    public static function statusLabel($status)
    {
        $normalized = self::normalizeStatus($status);
        $labels = [
            'pending' => 'Pending',
            'paid' => 'Paid',
            'cancelled' => 'Cancelled',
        ];

        return isset($labels[$normalized]) ? $labels[$normalized] : 'Pending';
    }

    public static function canTransit($fromStatus, $toStatus)
    {
        $from = self::normalizeStatus($fromStatus);
        $to = self::normalizeStatus($toStatus);
        $allowed = isset(self::$statusTransitionMap[$from]) ? self::$statusTransitionMap[$from] : [];
        return in_array($to, $allowed, true);
    }

    public static function availableActions($status)
    {
        $normalized = self::normalizeStatus($status);
        $actions = [];

        if ($normalized === 'pending') {
            $actions[] = 'pay';
            $actions[] = 'cancel';
        }

        return $actions;
    }

    public function updateOrderStatus(Order $order, $targetStatus)
    {
        if (!self::hasStatusColumn()) {
            return ['ok' => false, 'message' => 'Order status feature is unavailable', 'errorCode' => 'ORDER_STATUS_UNAVAILABLE'];
        }

        $currentStatus = self::normalizeStatus($order->getData('order_status'));
        $nextStatus = self::normalizeStatus($targetStatus);

        if ($currentStatus === $nextStatus) {
            return ['ok' => true, 'message' => 'Order status unchanged', 'status' => $currentStatus];
        }

        if (!self::canTransit($currentStatus, $nextStatus)) {
            return ['ok' => false, 'message' => 'Current order status does not allow this action', 'errorCode' => 'ORDER_STATUS_NOT_ALLOWED'];
        }

        $saved = $order->save([
            'order_status' => $nextStatus,
        ]);

        if (!$saved) {
            return ['ok' => false, 'message' => 'Update order status failed', 'errorCode' => 'ORDER_STATUS_UPDATE_FAILED'];
        }

        return ['ok' => true, 'message' => 'Order status updated', 'status' => $nextStatus];
    }
}
