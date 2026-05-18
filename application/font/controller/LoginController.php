<?php
namespace app\font\controller;

use app\common\model\User;
use think\captcha\Captcha;
use think\Controller;
use think\Request;

class LoginController extends Controller
{
    public function index()
    {
        return $this->fetch();
    }

    public function login()
    {
        $postData = Request::instance()->post();
        if (!$this->checkVerify($postData)) {
            return json(['code' => 0, 'msg' => '验证码有误']);
        }

        $user = User::get(['user_account' => $postData['userAccount'] ?? '']);
        if (is_null($user)) {
            return json(['code' => 0, 'msg' => '该用户不存在']);
        }

        if (!password_verify($postData['userPwd'] ?? '', $user->getData('user_pwd'))) {
            return json(['code' => 0, 'msg' => '密码错误']);
        }

        session('usersId', $user->getData('user_id'));
        return json(['code' => 1, 'url' => (string) url('Personal/index')]);
    }

    public function verify()
    {
        $fontFile = 'D:/pets_fonts/1.ttf';
        if (!is_file($fontFile)) {
            $fontFile = ROOT_PATH . 'public/static/fonts/1.ttf';
        }

        $config = [
            'fontSize' => 30,
            'length'   => 4,
            'useNoise' => false,
            'fontttf'  => str_replace('\\', '/', $fontFile),
        ];
        return (new Captcha($config))->entry();
    }

    public function add()
    {
        return $this->fetch();
    }

    public function insert($userName, $userSex, $userEmail, $userAccount, $userrePwd, $userPhone, $rchargepwd)
    {
        $postData = Request::instance()->post();
        if (!$this->checkVerify($postData)) {
            return '验证码有误';
        }

        $exists = User::get(['user_account' => $postData['userAccount'] ?? '']);
        if (!is_null($exists)) {
            return '该账户已存在';
        }

        $newUser = new User();
        $newUser->user_name = $userName;
        $newUser->user_sex = $userSex;
        $newUser->user_email = $userEmail;
        $newUser->user_phone = $userPhone;
        $newUser->user_account = $userAccount;
        $newUser->user_pwd = password_hash($userrePwd, PASSWORD_DEFAULT);
        $newUser->rcharge_pwd = password_hash($rchargepwd, PASSWORD_DEFAULT);
        $newUser->update_time = date('Y-m-d H:i:s');
        $newUser->creat_time = date('Y-m-d H:i:s');

        if ($newUser->save()) {
            return '注册成功';
        }
        return '注册失败，请联系管理员';
    }

    public function find()
    {
        return $this->fetch();
    }

    public function findpwd($userAccount, $userPhone, $userNpwd, $userNrpwd)
    {
        $postData = Request::instance()->post();
        if (!$this->checkVerify($postData)) {
            return '验证码有误';
        }

        $user = User::get(['user_account' => $postData['userAccount'] ?? '']);
        if (is_null($user)) {
            return '该用户不存在,请检查后再来!';
        }

        if (($user->getData('user_phone') ?? '') !== ($postData['userPhone'] ?? '')) {
            return '手机号错误!';
        }

        $user->user_pwd = password_hash($userNpwd, PASSWORD_DEFAULT);
        $user->rcharge_pwd = password_hash($userNrpwd, PASSWORD_DEFAULT);
        $user->save();
        return '重置成功';
    }

    private function checkVerify(array $postData)
    {
        $verify = isset($postData['verify']) ? trim($postData['verify']) : '';
        if ($verify === '') {
            return false;
        }
        return captcha_check($verify);
    }
}
