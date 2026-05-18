<?php
namespace app\index\controller;
use think\Controller;   //用于与V层进行数据传递
use think\Request;    //用于接收页面的返回请求
use app\common\model\Admin; //获取教师的模型
use think\captcha\Captcha;//获取验证码功能块



class AloginController extends Controller
{
	//访问到登录页面的触发器
    public function index(){
		
		//显示到登录页面
    return $this->fetch();
	}
	
	//确认登录的触发器
	public function login(){
		
		//接收post信息 (form表单里面的所有内容)
		$postData = Request::instance()->post();
		
		
		
		//验证账号是否存在
		$map = array('admin_account' => $postData['adminAccount']);
		$Admin = Admin::get($map);
		
		// $user要么是一个对象 要么就是null
		if(!is_null($Admin)){
			//验证密码是否正确
			if(!password_verify($postData['adminPwd'], $Admin->getData('admin_pwd'))){
				//密码错误的情况
				return $this->error('密码错误!',url('index'));
			}else{
				//用户名密码正确,将这个登录进来的老师id存到session里面
				session('adminId',$Admin->getData('admin_id'));
				return $this->success('登录成功',url('Admin/dashboard'));
			}
		}else{
			//用户名不存在，提示，跳转回到登录界面
			return $this->error('该用户不存在,请检查后再来!',url('index'));
		}
	}
	
	
	
	
	
	
	
	
	
	
	
}
