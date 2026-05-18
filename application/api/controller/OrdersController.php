<?php
namespace app\api\controller;

use app\common\model\Goods;
use app\common\model\Order;
use app\common\model\Pets;
use app\common\model\User;
use app\common\service\OrderService;
use think\Request;

class OrdersController extends BaseApiController
{
    public function updateStatus()
    {
        $user = $this->requireLogin();
        if (!$user instanceof User) {
            return $user;
        }

        $request = Request::instance();
        $orderId = (int) $request->post('orderId', 0);
        if ($orderId <= 0) {
            $orderId = (int) $request->post('id', 0);
        }
        if ($orderId <= 0) {
            $orderId = (int) $request->param('orderId/d', 0);
        }
        if ($orderId <= 0) {
            $orderId = (int) $request->param('id/d', 0);
        }

        $action = strtolower(trim((string) $request->post('action', $request->param('action', ''))));
        if ($orderId <= 0 || $action === '') {
            return $this->errorResponse('orderId and action are required', [], 'INVALID_PARAMS');
        }

        $actionToStatus = [
            'pay' => 'paid',
            'cancel' => 'cancelled',
        ];
        if (!isset($actionToStatus[$action])) {
            return $this->errorResponse('Invalid action', [], 'INVALID_ACTION');
        }

        $order = Order::where('order_id', $orderId)
            ->where('user_id', $this->userId())
            ->find();
        if (!$order instanceof Order) {
            return $this->errorResponse('Order not found', [], 'ORDER_NOT_FOUND');
        }

        $result = (new OrderService())->updateOrderStatus($order, $actionToStatus[$action]);
        if (!$result['ok']) {
            $errorCode = isset($result['errorCode']) ? $result['errorCode'] : 'ORDER_STATUS_UPDATE_FAILED';
            return $this->errorResponse($result['message'], [], $errorCode);
        }

        $freshOrder = Order::where('order_id', $orderId)
            ->where('user_id', $this->userId())
            ->find();
        if (!$freshOrder instanceof Order) {
            return $this->errorResponse('Order not found', [], 'ORDER_NOT_FOUND');
        }

        return $this->successResponse([
            'action' => $action,
            'item' => $this->formatOrderDetail($freshOrder),
        ], $result['message']);
    }

    public function detail()
    {
        $user = $this->requireLogin();
        if (!$user instanceof User) {
            return $user;
        }

        $request = Request::instance();
        $orderId = (int) $request->param('id/d', 0);
        if ($orderId <= 0) {
            $orderId = (int) $request->param('orderId/d', 0);
        }
        if ($orderId <= 0) {
            return $this->errorResponse('order id is required', [], 'INVALID_PARAMS');
        }

        $order = Order::where('order_id', $orderId)
            ->where('user_id', $this->userId())
            ->find();
        if (!$order instanceof Order) {
            return $this->errorResponse('Order not found', [], 'ORDER_NOT_FOUND');
        }

        return $this->successResponse([
            'item' => $this->formatOrderDetail($order),
        ]);
    }

    public function index()
    {
        $user = $this->requireLogin();
        if (!$user instanceof User) {
            return $user;
        }

        $request = Request::instance();
        $page = max(1, (int) $request->param('page/d', 1));
        $pageSize = max(1, min(20, (int) $request->param('pageSize/d', 10)));
        $orders = Order::where('user_id', $this->userId())
            ->order('order_id desc')
            ->paginate($pageSize, false, ['page' => $page]);

        $items = [];
        foreach ($orders->items() as $order) {
            $items[] = $this->formatOrderSummary($order);
        }

        return $this->successResponse([
            'list' => $items,
            'pagination' => [
                'page' => $page,
                'pageSize' => $pageSize,
                'total' => (int) $orders->total(),
                'pages' => (int) $orders->lastPage(),
            ],
        ]);
    }

    public function create()
    {
        $user = $this->requireLogin();
        if (!$user instanceof User) {
            return $user;
        }

        $request = Request::instance();
        $type = strtolower(trim((string) $request->post('type', $request->param('type', ''))));
        $itemId = (int) $request->post('itemId', 0);

        if ($itemId <= 0) {
            $itemId = (int) $request->post('item_id', 0);
        }
        if ($itemId <= 0) {
            $itemId = (int) $request->param('itemId', 0);
        }
        if ($itemId <= 0) {
            $itemId = (int) $request->param('item_id', 0);
        }

        if ($type === 'pet') {
            $type = 'pets';
        }

        if (!in_array($type, ['goods', 'pets'], true) || $itemId <= 0) {
            return $this->errorResponse('type and itemId are required', [], 'INVALID_PARAMS');
        }

        if ($type === 'goods') {
            $item = Goods::get($itemId);
            if (is_null($item)) {
                return $this->errorResponse('Goods not found', [], 'GOODS_NOT_FOUND');
            }

            $result = (new OrderService())->createOrder(
                $this->userId(),
                (int) $item->getData('goods_id'),
                (string) $item->getData('goods_name'),
                (float) $item->getData('goods_price')
            );
        } else {
            $item = Pets::get($itemId);
            if (is_null($item)) {
                return $this->errorResponse('Pet not found', [], 'PETS_NOT_FOUND');
            }

            $result = (new OrderService())->createOrder(
                $this->userId(),
                (int) $item->getData('pets_id'),
                (string) $item->getData('pets_name'),
                (float) $item->getData('pets_price')
            );
        }

        if (!$result['ok']) {
            $errorCode = isset($result['errorCode']) ? $result['errorCode'] : 'ORDER_CREATE_FAILED';
            return $this->errorResponse($result['message'], [], $errorCode);
        }

        return $this->successResponse([
            'type' => $type,
            'itemId' => $itemId,
            'orderId' => isset($result['orderId']) ? (int) $result['orderId'] : 0,
            'idempotent' => !empty($result['idempotent']),
        ], $result['message']);
    }

    private function formatOrderSummary(Order $order)
    {
        $status = OrderService::normalizeStatus($order->getData('order_status'));

        return [
            'id' => (int) $order->getData('order_id'),
            'userId' => (int) $order->getData('user_id'),
            'goodsId' => (int) $order->getData('goods_id'),
            'goodsName' => (string) $order->getData('goods_name'),
            'price' => (float) $order->getData('order_price'),
            'status' => $status,
            'statusLabel' => OrderService::statusLabel($status),
            'availableActions' => OrderService::availableActions($status),
            'createdAt' => (string) $order->getData('creat_time'),
        ];
    }

    private function formatOrderDetail(Order $order)
    {
        $summary = $this->formatOrderSummary($order);
        $source = $this->resolveOrderSource($summary['goodsId'], $summary['goodsName']);

        return array_merge($summary, [
            'sourceType' => $source['type'],
            'sourceItem' => $source['item'],
        ]);
    }

    private function resolveOrderSource($itemId, $itemName)
    {
        $goods = Goods::where('goods_id', (int) $itemId)
            ->where('goods_name', (string) $itemName)
            ->find();
        if ($goods instanceof Goods) {
            return [
                'type' => 'goods',
                'item' => [
                    'id' => (int) $goods->getData('goods_id'),
                    'name' => (string) $goods->getData('goods_name'),
                    'price' => (float) $goods->getData('goods_price'),
                    'image' => (string) $goods->getData('img_src'),
                ],
            ];
        }

        $pet = Pets::where('pets_id', (int) $itemId)
            ->where('pets_name', (string) $itemName)
            ->find();
        if ($pet instanceof Pets) {
            return [
                'type' => 'pets',
                'item' => [
                    'id' => (int) $pet->getData('pets_id'),
                    'name' => (string) $pet->getData('pets_name'),
                    'price' => (float) $pet->getData('pets_price'),
                    'image' => (string) $pet->getData('img_src'),
                    'breed' => (string) $pet->getData('pets_breed'),
                    'sex' => (string) $pet->getData('pets_sex'),
                    'age' => (string) $pet->getData('pets_age'),
                ],
            ];
        }

        return [
            'type' => 'unknown',
            'item' => [
                'id' => (int) $itemId,
                'name' => (string) $itemName,
                'image' => '',
            ],
        ];
    }
}
