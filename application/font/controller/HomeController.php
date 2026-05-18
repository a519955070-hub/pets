<?php
namespace app\font\controller;
// use think\Db;
use think\Controller;//与v层数据传递
use think\Request;//接收页面的返回请求
use app\common\model\Logs;//导入日志模块
use app\common\model\User;//导入日志模块
use app\common\model\Admin;//导入日志模块


class HomeController extends Controller
{
	
		public function index(){
			
			// //验证用户是否登录
			// $userId = session('userId');
			// //如果这个session信息为null 那么就是这个用户没有登录
			// if($userId==null){
			// 	//返回登录界面
			// 	return $this->error('请登录',url('Login/index'));
			// }
			
			
			
			
			//取回打包后的数据
			$htmls = $this->fetch();
			
			//将数据返回给用户
			return $htmls;
		
		
		
		}
		
		
		
		
		
		
}