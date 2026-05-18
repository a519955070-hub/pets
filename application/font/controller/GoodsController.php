<?php
namespace app\font\controller;

use app\common\model\Goods;
use app\common\model\Pets;
use app\common\model\User;
use app\common\service\OrderService;
use think\Request;

class GoodsController extends BaseUserController
{
    public function index()
    {
        $userId = $this->userId();
        $myuser = User::get($userId);
        if (is_null($myuser)) {
            return $this->error('用户不存在');
        }
        $this->assign('myuser', $myuser);

        $pageSize = 5;
        $goods = (new Goods())->paginate($pageSize);
        $pets = (new Pets())->paginate($pageSize);

        $this->assign('goods', $goods);
        $this->assign('pets', $pets);
        return $this->fetch();
    }

    public function edit()
    {
        $id = Request::instance()->param('id/d');
        $pets = Pets::get($id);
        if (is_null($pets)) {
            return $this->error('宠物不存在');
        }
        $this->assign('Pets', $pets);
        return $this->fetch();
    }

    public function shop()
    {
        $id = Request::instance()->param('id/d');
        $goods = Goods::get($id);
        if (is_null($goods)) {
            return $this->error('商品不存在');
        }
        $this->assign('Goods', $goods);
        return $this->fetch();
    }

    public function order($goodsName, $goodsId, $goodsPrice)
    {
        if (empty($goodsId) || !is_numeric($goodsPrice) || $goodsPrice <= 0) {
            return $this->jsonError('参数无效');
        }
        $result = (new OrderService())->createOrder($this->userId(), $goodsId, $goodsName, $goodsPrice);
        return $result['ok'] ? $this->jsonSuccess($result['message']) : $this->jsonError($result['message']);
    }

    public function pets($petsName, $petsId, $petsPrice)
    {
        if (empty($petsId) || !is_numeric($petsPrice) || $petsPrice <= 0) {
            return $this->jsonError('参数无效');
        }
        $result = (new OrderService())->createOrder($this->userId(), $petsId, $petsName, $petsPrice);
        return $result['ok'] ? $this->jsonSuccess($result['message']) : $this->jsonError($result['message']);
    }
}
