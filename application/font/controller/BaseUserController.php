<?php
namespace app\font\controller;

use think\Controller;
use app\common\model\User;

abstract class BaseUserController extends Controller
{
    protected function _initialize()
    {
        parent::_initialize();
        if (!session('usersId')) {
            $this->error('请登录', url('Login/index'));
        }
    }

    protected function userId()
    {
        return (int) session('usersId');
    }

    public function logOut()
    {
        if (User::sessionNull()) {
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
