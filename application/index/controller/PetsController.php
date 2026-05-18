<?php
namespace app\index\controller;

use app\common\model\Pets;
use app\common\service\DashboardService;
use app\common\service\LogService;
use app\common\service\UploadService;
use think\Db;
use think\Request;

class PetsController extends BaseAdminController
{
    public function index()
    {
        $pageSize = 4;
        $petsModel = new Pets();

        $name = trim((string) Request::instance()->get('name', ''));
        $psex = trim((string) Request::instance()->get('psex', ''));
        if ($name !== '') {
            $petsModel->where('pets_name', 'like', '%' . $name . '%');
        }
        if ($psex !== '') {
            $petsModel->where('pets_sex', '=', $psex);
        }

        $pets = $petsModel->paginate($pageSize, false, ['query' => ['name' => $name]]);

        $summary = (new DashboardService())->getPetsSummary();
        $this->assign('pets', $pets);
        $this->assign('total', $summary['total']);
        $this->assign('avg_price', $summary['avg_price']);
        return $this->fetch();
    }

    public function delete()
    {
        $id = Request::instance()->param('id/d');
        if (empty($id) || $id <= 0) {
            return $this->error('参数无效');
        }
        $pets = Pets::get($id);
        if (is_null($pets)) {
            return $this->error('宠物不存在');
        }
        $name = $pets->getData('pets_name');

        Db::startTrans();
        try {
            if (!$pets->delete()) {
                Db::rollback();
                return $this->error('删除失败，请联系管理员');
            }
            LogService::record($this->adminId(), '删除了宠物', $name);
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

    public function insert($petsName, $petsBreed, $petsSex, $petsAge, $petsPrice)
    {
        if (empty(trim($petsName))) {
            return $this->jsonError('宠物名称不能为空');
        }
        if (!is_numeric($petsPrice) || $petsPrice < 0) {
            return $this->jsonError('宠物价格无效');
        }

        $uploadResult = (new UploadService())->uploadImage('image', 'imgs', true);
        if (!$uploadResult['ok']) {
            return $this->jsonError($uploadResult['message']);
        }

        $newPets = new Pets();
        $newPets->pets_name = $petsName;
        $newPets->pets_breed = $petsBreed;
        $newPets->pets_age = $petsAge;
        $newPets->pets_sex = $petsSex;
        $newPets->pets_price = $petsPrice;
        $newPets->img_src = $uploadResult['path'];
        $newPets->creat_time = date('Y-m-d H:i:s');

        if ($newPets->save()) {
            LogService::record($this->adminId(), '新增了宠物', $petsName);
            return $this->jsonSuccess('新增成功');
        }
        return $this->jsonError('新增失败，请联系管理员');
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

    public function update($petsName, $petsBreed, $petsSex, $petsAge, $petsPrice, $petsId)
    {
        if (empty(trim($petsName))) {
            return $this->jsonError('宠物名称不能为空');
        }
        if (!is_numeric($petsPrice) || $petsPrice < 0) {
            return $this->jsonError('宠物价格无效');
        }

        $pets = Pets::get($petsId);
        if (is_null($pets)) {
            return $this->jsonError('宠物不存在');
        }

        $pets->pets_name = $petsName;
        $pets->pets_breed = $petsBreed;
        $pets->pets_sex = $petsSex;
        $pets->pets_age = $petsAge;
        $pets->pets_price = $petsPrice;

        $uploadResult = (new UploadService())->uploadImage('image', 'imgs', false);
        if (!$uploadResult['ok']) {
            return $this->jsonError($uploadResult['message']);
        }
        if (!empty($uploadResult['path'])) {
            $pets->img_src = $uploadResult['path'];
        }

        if ($pets->save()) {
            LogService::record($this->adminId(), "修改宠物: {$petsName}", $petsName);
            return $this->jsonSuccess('修改成功');
        }
        return $this->jsonError('修改失败');
    }
}
