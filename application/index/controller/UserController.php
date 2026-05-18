<?php
namespace app\index\controller;

use app\common\model\User;
use app\common\service\DashboardService;
use app\common\service\LogService;
use think\Db;
use think\Request;

class UserController extends BaseAdminController
{
    public function index()
    {
        $pageSize = 5;
        $userModel = new User();

        $name = trim((string) Request::instance()->get('name', ''));
        $sex = trim((string) Request::instance()->get('sex', ''));

        if ($name !== '') {
            $userModel->where('user_name', 'like', '%' . $name . '%');
        }
        if ($sex !== '') {
            $userModel->where('user_sex', '=', $sex);
        }

        $users = $userModel->paginate($pageSize, false, ['query' => ['name' => $name]]);

        $summary = (new DashboardService())->getUserSummary();
        $this->assign('user', $users);
        $this->assign('total', $summary['total']);
        $this->assign('today', $summary['today']);
        $this->assign('avg_balance', $summary['avg_balance']);
        return $this->fetch();
    }

    public function delete()
    {
        $id = Request::instance()->param('id/d');
        if (empty($id) || $id <= 0) {
            return $this->error('参数无效');
        }
        $user = User::get($id);
        if (is_null($user)) {
            return $this->error('用户不存在');
        }
        $name = $user->getData('user_name');

        Db::startTrans();
        try {
            if (!$user->delete()) {
                Db::rollback();
                return $this->error('删除失败，请联系管理员');
            }
            LogService::record($this->adminId(), '删除了用户', $name);
            Db::commit();
            return $this->success('删除成功', url('index'));
        } catch (\Exception $e) {
            Db::rollback();
            return $this->error('删除失败，请联系管理员');
        }
    }

    public function edit()
    {
        $id = Request::instance()->param('id/d');
        $user = User::get($id);
        if (is_null($user)) {
            return $this->error('用户不存在');
        }
        $this->assign('User', $user);
        return $this->fetch();
    }

    public function update($userName, $userId, $userAccount, $userPwd, $userBalance, $userSex, $userPhone, $userEmail, $userRpwd)
    {
        if (empty(trim($userName))) {
            return $this->jsonError('用户名不能为空');
        }
        if (!is_numeric($userBalance) || $userBalance < 0) {
            return $this->jsonError('余额无效');
        }

        $user = User::get($userId);
        if (is_null($user)) {
            return $this->jsonError('用户不存在');
        }

        $user->user_name = $userName;
        $user->user_account = $userAccount;
        if (!empty($userPwd)) {
            $user->user_pwd = password_hash($userPwd, PASSWORD_DEFAULT);
        }
        if (!empty($userRpwd)) {
            $user->rcharge_pwd = password_hash($userRpwd, PASSWORD_DEFAULT);
        }
        $user->user_balance = $userBalance;
        $user->user_sex = $userSex;
        $user->user_phone = $userPhone;
        $user->user_email = $userEmail;
        $user->update_time = date('Y-m-d H:i:s');

        if ($user->save()) {
            LogService::record($this->adminId(), "修改用户: {$userName}", $userName);
            return $this->jsonSuccess('修改成功');
        }
        return $this->jsonError('修改失败');
    }
}
