<?php
namespace app\index\controller;

use app\common\model\Order;
use app\common\service\LogService;
use app\common\service\OrderService;
use think\Db;
use think\Request;

class OrderController extends BaseAdminController
{
    public function index()
    {
        $pageSize = 8;
        $keyword = trim((string) Request::instance()->get('keyword', ''));
        $statusEnabled = OrderService::hasStatusColumn();

        $query = Db::table('t_order')
            ->alias('o')
            ->join('t_user u', 'o.user_id = u.user_id', 'LEFT');

        if ($keyword !== '') {
            $query->where(function ($subQuery) use ($keyword) {
                if (is_numeric($keyword)) {
                    $keywordId = (int) $keyword;
                    $subQuery->where('o.order_id', $keywordId)
                        ->whereOr('o.user_id', $keywordId)
                        ->whereOr('o.goods_id', $keywordId);
                }

                $subQuery->whereOr('o.goods_name', 'like', '%' . $keyword . '%')
                    ->whereOr('u.user_name', 'like', '%' . $keyword . '%')
                    ->whereOr('u.user_account', 'like', '%' . $keyword . '%');
            });
        }

        $field = "o.order_id,o.user_id,o.goods_id,o.goods_name,o.order_price,o.creat_time,IFNULL(NULLIF(u.user_name, ''), IFNULL(CONCAT('User#', o.user_id), 'Unknown User')) AS buyer_name,IFNULL(NULLIF(u.user_account, ''), '-') AS buyer_account";
        if ($statusEnabled) {
            $field .= ",IFNULL(NULLIF(o.order_status, ''), 'pending') AS order_status";
        } else {
            $field .= ",'pending' AS order_status";
        }

        $orders = $query
            ->field($field)
            ->order('o.order_id desc')
            ->paginate($pageSize, false, ['query' => ['keyword' => $keyword]]);

        $this->assign('orders', $orders);
        $this->assign('status_enabled', $statusEnabled);
        $this->assign('total', (int) Db::table('t_order')->count());
        $this->assign('today', (int) Db::table('t_order')->whereTime('creat_time', 'today')->count());
        $this->assign('total_amount', number_format((float) Db::table('t_order')->sum('order_price'), 2, '.', ''));
        $this->assign('avg_amount', number_format((float) Db::table('t_order')->avg('order_price'), 2, '.', ''));
        return $this->fetch();
    }

    public function updateStatus()
    {
        if (!OrderService::hasStatusColumn()) {
            return $this->error('Please run order status migration first');
        }

        $id = Request::instance()->param('id/d');
        $status = Request::instance()->param('status/s', '');
        $statusMap = [
            'pending'   => 'pending',
            'paid'      => 'paid',
            'completed' => 'completed',
            'cancelled' => 'cancelled',
        ];

        if (empty($id) || !isset($statusMap[$status])) {
            return $this->error('Invalid request');
        }

        $order = Order::get($id);
        if (is_null($order)) {
            return $this->error('Order not found');
        }

        $targetStatus = $statusMap[$status];
        if ($order->getData('order_status') === $targetStatus) {
            return $this->success('No status change', url('index'));
        }

        $order->order_status = $targetStatus;
        if ($order->save()) {
            LogService::record($this->adminId(), 'Updated order status to ' . $targetStatus, 'Order#' . $order->getData('order_id'));
            return $this->success('Status updated', url('index'));
        }

        return $this->error('Status update failed');
    }

    public function delete()
    {
        $id = Request::instance()->param('id/d');
        if (empty($id) || $id <= 0) {
            return $this->error('Invalid request');
        }

        $order = Order::get($id);
        if (is_null($order)) {
            return $this->error('Order not found');
        }

        $target = 'Order#' . $order->getData('order_id') . ' ' . $order->getData('goods_name');

        Db::startTrans();
        try {
            if (!$order->delete()) {
                Db::rollback();
                return $this->error('Delete failed');
            }

            LogService::record($this->adminId(), 'Deleted order', $target);
            Db::commit();
            return $this->success('Delete success', url('index'));
        } catch (\Exception $e) {
            Db::rollback();
            return $this->error('Delete failed');
        }
    }

    public function statistics()
    {
        // 多表查询：订单表 JOIN 用户表，按用户分组统计
        $userStats = Db::table('t_order')
            ->alias('o')
            ->join('t_user u', 'o.user_id = u.user_id', 'LEFT')
            ->field('o.user_id,
                     IFNULL(NULLIF(u.user_name, ""), CONCAT("User#", o.user_id)) AS user_name,
                     IFNULL(NULLIF(u.user_account, ""), "-") AS user_account,
                     COUNT(o.order_id) AS order_count,
                     SUM(o.order_price) AS total_amount,
                     AVG(o.order_price) AS avg_amount')
            ->group('o.user_id')
            ->order('total_amount DESC')
            ->select();

        // 商品销量统计：订单表按商品分组
        $goodsStats = Db::table('t_order')
            ->field('goods_id, goods_name,
                     COUNT(*) AS sales_count,
                     SUM(order_price) AS sales_amount')
            ->group('goods_id, goods_name')
            ->order('sales_count DESC')
            ->limit(10)
            ->select();

        // KPI 数据
        $total = Db::table('t_order')->count();
        $today = Db::table('t_order')->whereTime('creat_time', 'today')->count();
        $totalAmount = Db::table('t_order')->sum('order_price');
        $avgAmount = Db::table('t_order')->avg('order_price');

        $this->assign('user_stats', $userStats);
        $this->assign('goods_stats', $goodsStats);
        $this->assign('total', $total);
        $this->assign('today', $today);
        $this->assign('total_amount', number_format($totalAmount, 2, '.', ''));
        $this->assign('avg_amount', number_format($avgAmount, 2, '.', ''));
        return $this->fetch();
    }
}
