<?php
namespace app\font\controller;

use app\common\model\Order;
use app\common\model\User;

class OrdersController extends BaseUserController
{
    public function index()
    {
        $userId = $this->userId();
        $myuser = User::get($userId);
        $this->assign('myuser', $myuser);

        $pageSize = 5;
        $orders = (new Order())->where('user_id', $userId)->paginate($pageSize, false, ['query' => ['name' => $userId]]);
        $this->assign('orders', $orders);
        return $this->fetch();
    }
}
