<?php
namespace app\font\controller;

use app\common\model\User;
use think\Db;
use think\Request;

class PersonalController extends BaseUserController
{
    public function index()
    {
        $userId = $this->userId();
        $myuser = User::get($userId);
        if (is_null($myuser)) {
            return $this->error('用户不存在');
        }
        $this->assign('myuser', $myuser);
        return $this->fetch();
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

    public function update($userName, $userAccount, $userSex, $userPhone, $userEmail, $userId)
    {
        if ($this->userId() != $userId) {
            return $this->jsonError('无权操作');
        }
        if (empty(trim($userName))) {
            return $this->jsonError('用户名不能为空');
        }

        $user = User::get($userId);
        if (is_null($user)) {
            return $this->jsonError('用户不存在');
        }

        $user->user_name = $userName;
        $user->user_account = $userAccount;
        $user->user_sex = $userSex;
        $user->user_phone = $userPhone;
        $user->user_email = $userEmail;

        if ($user->save()) {
            return $this->jsonSuccess('修改成功');
        }
        return $this->jsonError('修改失败');
    }

    public function pwd()
    {
        $id = Request::instance()->param('id/d');
        $user = User::get($id);
        if (is_null($user)) {
            return $this->error('用户不存在');
        }
        $this->assign('User', $user);
        return $this->fetch();
    }

    public function epwd($userId, $userPwd, $userNpwd, $userRpwd, $userNrpwd)
    {
        if ($this->userId() != $userId) {
            return $this->jsonError('无权操作');
        }
        if (empty($userNpwd) || strlen($userNpwd) < 6) {
            return $this->jsonError('新密码长度不能少于6位');
        }
        if ($userNpwd !== $userNrpwd) {
            return $this->jsonError('两次输入的新密码不一致');
        }

        $user = User::get($userId);
        if (is_null($user)) {
            return $this->jsonError('用户不存在');
        }

        $pwd = $user->getData('user_pwd');
        $rpwd = $user->getData('rcharge_pwd');

        if (!password_verify($userPwd, $pwd)) {
            return $this->jsonError('旧密码错误');
        }
        if (!password_verify($userRpwd, $rpwd)) {
            return $this->jsonError('旧支付密码错误');
        }

        $user->user_pwd = password_hash($userNpwd, PASSWORD_DEFAULT);
        $user->rcharge_pwd = password_hash($userNrpwd, PASSWORD_DEFAULT);

        if ($user->save()) {
            return $this->jsonSuccess('修改成功');
        }
        return $this->jsonError('修改失败');
    }

    public function money()
    {
        $id = Request::instance()->param('id/d');
        $user = User::get($id);
        if (is_null($user)) {
            return $this->error('用户不存在');
        }
        $this->assign('User', $user);
        return $this->fetch();
    }

    public function addmoney($userBalance, $userPwd, $userRpwd, $userId)
    {
        if ($this->userId() != $userId) {
            return $this->jsonError('无权操作');
        }

        $amount = (float) $userBalance;
        if ($amount <= 0) {
            return $this->jsonError('充值金额必须大于0');
        }

        Db::startTrans();
        try {
            $user = User::where('user_id', (int) $userId)->lock(true)->find();
            if (is_null($user)) {
                Db::rollback();
                return $this->jsonError('用户不存在');
            }

            $pwd = $user->getData('user_pwd');
            $rpwd = $user->getData('rcharge_pwd');
            if (!password_verify($userPwd, $pwd)) {
                Db::rollback();
                return $this->jsonError('密码错误');
            }
            if (!password_verify($userRpwd, $rpwd)) {
                Db::rollback();
                return $this->jsonError('交易密码错误');
            }

            $balance = (float) $user->getData('user_balance');
            $user->user_balance = round($balance + $amount, 2);
            if (!$user->save()) {
                Db::rollback();
                return $this->jsonError('充值失败');
            }

            Db::commit();
            return $this->jsonSuccess('充值成功');
        } catch (\Exception $e) {
            Db::rollback();
            return $this->jsonError('充值失败');
        }
    }
}
