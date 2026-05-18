<?php
namespace app\index\controller;

use think\Controller;
use app\common\model\Admin;

abstract class BaseAdminController extends Controller
{
    protected function _initialize()
    {
        parent::_initialize();
        if (!session('adminId')) {
            $this->error('请登录', url('Alogin/index'));
        }
    }

    protected function adminId()
    {
        return (int) session('adminId');
    }

    public function logOut()
    {
        if (Admin::sessionNull()) {
            return $this->success('退出成功', url('Home/index'));
        }
        return $this->error('退出失败，请联系管理员');
    }

    protected function jsonSuccess($msg, $data = [])
    {
        return json(['code' => 1, 'msg' => $msg, 'data' => $data]);
    }

    protected function jsonError($msg)
    {
        return json(['code' => 0, 'msg' => $msg, 'data' => []]);
    }
}
