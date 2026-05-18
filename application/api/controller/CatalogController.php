<?php
namespace app\api\controller;

use app\common\model\Goods;
use app\common\model\Pets;
use think\Request;

class CatalogController extends BaseApiController
{
    public function home()
    {
        $goods = Goods::order('goods_id desc')->limit(4)->select();
        $pets = Pets::order('pets_id desc')->limit(4)->select();

        return $this->successResponse([
            'goods' => $this->formatGoodsCollection($goods),
            'pets' => $this->formatPetsCollection($pets),
        ]);
    }

    public function goods()
    {
        $request = Request::instance();
        $page = max(1, (int) $request->param('page/d', 1));
        $pageSize = max(1, min(20, (int) $request->param('pageSize/d', 10)));
        $goods = Goods::order('goods_id desc')->paginate($pageSize, false, ['page' => $page]);

        return $this->successResponse([
            'list' => $this->formatGoodsCollection($goods->items()),
            'pagination' => [
                'page' => $page,
                'pageSize' => $pageSize,
                'total' => (int) $goods->total(),
                'pages' => (int) $goods->lastPage(),
            ],
        ]);
    }

    public function pets()
    {
        $request = Request::instance();
        $page = max(1, (int) $request->param('page/d', 1));
        $pageSize = max(1, min(20, (int) $request->param('pageSize/d', 10)));
        $pets = Pets::order('pets_id desc')->paginate($pageSize, false, ['page' => $page]);

        return $this->successResponse([
            'list' => $this->formatPetsCollection($pets->items()),
            'pagination' => [
                'page' => $page,
                'pageSize' => $pageSize,
                'total' => (int) $pets->total(),
                'pages' => (int) $pets->lastPage(),
            ],
        ]);
    }

    public function goodsDetail()
    {
        $id = (int) Request::instance()->param('id/d', 0);
        $goods = Goods::get($id);
        if (is_null($goods)) {
            return $this->errorResponse('Goods not found');
        }

        return $this->successResponse([
            'item' => $this->formatGoods($goods),
        ]);
    }

    public function petDetail()
    {
        $id = (int) Request::instance()->param('id/d', 0);
        $pet = Pets::get($id);
        if (is_null($pet)) {
            return $this->errorResponse('Pet not found');
        }

        return $this->successResponse([
            'item' => $this->formatPet($pet),
        ]);
    }

    private function formatGoodsCollection($goodsList)
    {
        $items = [];
        foreach ($goodsList as $goods) {
            $items[] = $this->formatGoods($goods);
        }

        return $items;
    }

    private function formatPetsCollection($petsList)
    {
        $items = [];
        foreach ($petsList as $pet) {
            $items[] = $this->formatPet($pet);
        }

        return $items;
    }

    private function formatGoods(Goods $goods)
    {
        return [
            'id' => (int) $goods->getData('goods_id'),
            'name' => (string) $goods->getData('goods_name'),
            'price' => (float) $goods->getData('goods_price'),
            'image' => (string) $goods->getData('img_src'),
            'createdAt' => (string) $goods->getData('creat_time'),
        ];
    }

    private function formatPet(Pets $pet)
    {
        return [
            'id' => (int) $pet->getData('pets_id'),
            'name' => (string) $pet->getData('pets_name'),
            'breed' => (string) $pet->getData('pets_breed'),
            'sex' => (string) $pet->getData('pets_sex'),
            'age' => (string) $pet->getData('pets_age'),
            'price' => (float) $pet->getData('pets_price'),
            'image' => (string) $pet->getData('img_src'),
            'createdAt' => (string) $pet->getData('creat_time'),
        ];
    }
}
