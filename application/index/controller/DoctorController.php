<?php
namespace app\index\controller;

use app\common\model\Doctor;
use app\common\service\DashboardService;
use app\common\service\LogService;
use app\common\service\UploadService;
use think\Db;
use think\Request;

class DoctorController extends BaseAdminController
{
    public function index()
    {
        $pageSize = 5;
        $doctorModel = new Doctor();

        $name = trim((string) Request::instance()->get('name', ''));
        if ($name !== '') {
            $doctorModel->where('doctor_name', 'like', '%' . $name . '%');
        }

        $doctor = $doctorModel->paginate($pageSize, false, ['query' => ['name' => $name]]);

        $summary = (new DashboardService())->getDoctorSummary();
        $this->assign('doctor', $doctor);
        $this->assign('total', $summary['total']);
        return $this->fetch();
    }

    public function add()
    {
        return $this->fetch();
    }

    public function insert($doctorName, $doctorProfile, $doctorSex)
    {
        if (empty(trim($doctorName))) {
            return $this->jsonError('医生姓名不能为空');
        }

        $uploadResult = (new UploadService())->uploadImage('image', 'imgs', true);
        if (!$uploadResult['ok']) {
            return $this->jsonError($uploadResult['message']);
        }

        $newDoctor = new Doctor();
        $newDoctor->doctor_name = $doctorName;
        $newDoctor->doctor_profile = $doctorProfile;
        $newDoctor->doctor_sex = $doctorSex;
        $newDoctor->img_src = $uploadResult['path'];
        $newDoctor->update_time = date('Y-m-d H:i:s');
        $newDoctor->creat_time = date('Y-m-d H:i:s');

        if ($newDoctor->save()) {
            LogService::record($this->adminId(), '新增了医生', $doctorName);
            return $this->jsonSuccess('新增成功');
        }
        return $this->jsonError('新增失败，请联系管理员');
    }

    public function edit()
    {
        $id = Request::instance()->param('id/d');
        $doctor = Doctor::get($id);
        if (is_null($doctor)) {
            return $this->error('医生不存在');
        }
        $this->assign('Doctor', $doctor);
        return $this->fetch();
    }

    public function update($doctorName, $doctorProfile, $doctorSex, $doctorId)
    {
        if (empty(trim($doctorName))) {
            return $this->jsonError('医生姓名不能为空');
        }

        $doctor = Doctor::get($doctorId);
        if (is_null($doctor)) {
            return $this->jsonError('医生不存在');
        }

        $doctor->doctor_name = $doctorName;
        $doctor->doctor_profile = $doctorProfile;
        $doctor->doctor_sex = $doctorSex;
        $doctor->update_time = date('Y-m-d H:i:s');

        $uploadResult = (new UploadService())->uploadImage('image', 'imgs', false);
        if (!$uploadResult['ok']) {
            return $this->jsonError($uploadResult['message']);
        }
        if (!empty($uploadResult['path'])) {
            $doctor->img_src = $uploadResult['path'];
        }

        if ($doctor->save()) {
            LogService::record($this->adminId(), "修改医生: {$doctorName}", $doctorName);
            return $this->jsonSuccess('修改成功');
        }
        return $this->jsonError('修改失败');
    }

    public function delete()
    {
        $id = Request::instance()->param('id/d');
        if (empty($id) || $id <= 0) {
            return $this->error('参数无效');
        }
        $doctor = Doctor::get($id);
        if (is_null($doctor)) {
            return $this->error('医生不存在');
        }
        $name = $doctor->getData('doctor_name');

        Db::startTrans();
        try {
            if (!$doctor->delete()) {
                Db::rollback();
                return $this->error('删除失败，请联系管理员');
            }
            LogService::record($this->adminId(), '删除了医生', $name);
            Db::commit();
            return $this->success('删除成功', url('index'));
        } catch (\Exception $e) {
            Db::rollback();
            return $this->error('删除失败，请联系管理员');
        }
    }
}
