<?php
namespace app\index\controller;

use app\common\model\Goods;
use app\common\service\DashboardService;
use app\common\service\LogService;
use app\common\service\UploadService;
use think\Db;
use think\Request;

class AdminController extends BaseAdminController
{
    public function dashboard()
    {
        $data = (new DashboardService())->getDashboardData();
        if (!isset($data['goods']) || !is_array($data['goods'])) {
            $data['goods'] = Db::table('t_goods')->field('goods_name,goods_price')->select();
        }
        $this->assign($data);
        return $this->fetch();
    }

    public function index()
    {
        $pageSize = 5;
        $goodsModel = new Goods();

        $name = trim((string) Request::instance()->get('name', ''));
        if ($name !== '') {
            $goodsModel->where('goods_name', 'like', '%' . $name . '%');
        }

        $goods = $goodsModel->paginate($pageSize, false, ['query' => ['name' => $name]]);
        $summary = (new DashboardService())->getGoodsSummary();

        $this->assign('goods', $goods);
        $this->assign('total', $summary['total']);
        $this->assign('today', $summary['today']);
        $this->assign('avg_price', $summary['avg_price']);
        $this->assign('low_stock', (new DashboardService())->getLowStockGoods());
        return $this->fetch();
    }

    public function delete()
    {
        $id = Request::instance()->param('id/d');
        if (empty($id) || $id <= 0) {
            return $this->error('参数无效');
        }
        $goods = Goods::get($id);
        if (is_null($goods)) {
            return $this->error('商品不存在');
        }

        $name = $goods->getData('goods_name');

        Db::startTrans();
        try {
            if (!$goods->delete()) {
                Db::rollback();
                return $this->error('删除失败，请联系管理员');
            }
            LogService::record($this->adminId(), '删除了商品', $name);
            Db::commit();
            return $this->success('删除成功', url('index'));
        } catch (\Exception $e) {
            Db::rollback();
            return $this->error('删除失败，请联系管理员');
        }
    }

    public function add()
    {
        return $this->fetch();
    }

    public function insert($goodsName, $goodsPrice)
    {
        if (empty(trim($goodsName))) {
            return $this->jsonError('商品名称不能为空');
        }
        if (!is_numeric($goodsPrice) || $goodsPrice < 0) {
            return $this->jsonError('商品价格无效');
        }

        $uploadResult = (new UploadService())->uploadImage('image', 'imgs', true);
        if (!$uploadResult['ok']) {
            return $this->jsonError($uploadResult['message']);
        }

        $newGoods = new Goods();
        $newGoods->goods_name = $goodsName;
        $newGoods->goods_price = $goodsPrice;
        $newGoods->img_src = $uploadResult['path'];
        $newGoods->update_time = date('Y-m-d H:i:s');
        $newGoods->creat_time = date('Y-m-d H:i:s');

        if ($newGoods->save()) {
            LogService::record($this->adminId(), '新增了商品', $goodsName);
            return $this->jsonSuccess('新增成功');
        }
        return $this->jsonError('新增失败，请联系管理员');
    }

    public function edit()
    {
        $id = Request::instance()->param('id/d');
        $goods = Goods::get($id);
        if (is_null($goods)) {
            return $this->error('商品不存在');
        }
        $this->assign('Goods', $goods);
        return $this->fetch();
    }

    public function update($goodsName, $goodsPrice, $goodsId)
    {
        if (empty(trim($goodsName))) {
            return $this->jsonError('商品名称不能为空');
        }
        if (!is_numeric($goodsPrice) || $goodsPrice < 0) {
            return $this->jsonError('商品价格无效');
        }

        $goods = Goods::get($goodsId);
        if (is_null($goods)) {
            return $this->jsonError('商品不存在');
        }

        $oldName = $goods->goods_name;
        $oldPrice = $goods->goods_price;

        $goods->goods_name = $goodsName;
        $goods->goods_price = $goodsPrice;
        $goods->update_time = date('Y-m-d H:i:s');

        if ($goods->save()) {
            LogService::record($this->adminId(), "修改商品: {$oldName}({$oldPrice}) → {$goodsName}({$goodsPrice})", $goodsName);
            return $this->jsonSuccess('修改成功');
        }
        return $this->jsonError('修改失败');
    }

    public function goodsecharts()
    {
        $data = (new DashboardService())->getGoodsChartData();
        $this->assign($data);
        return $this->fetch();
    }
}
