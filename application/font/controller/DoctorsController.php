<?php
namespace app\font\controller;
use think\Controller;
use app\common\model\User;
use app\common\model\Doctor;


class DoctorsController extends Controller
{
	
		public function index(){
			
			$pageSize = 5;//每页出现5条
			
			$Doctor = new Doctor;//引入教师模板
			
			
			
			//定制查询信息
			$Doctor = $Doctor->paginate($pageSize);
			
			//向V层传数据
			$this->assign('doctor',$Doctor);
			
			//取回打包后的数据
			$htmls = $this->fetch();
			
			//将数据返回给用户
			return $htmls;
		
		
		
		}
		
		
		//退出业务的触发器
		public function logOut(){
			//调用Teacher模型里面的清空session方法
			if(User::sessionNull()){
				return $this->success("退出成功！",url('Home/index'));
			}else{
				return $this->error('退出失败，请联系管理员');
			}
		}
		
		
		
		
		
		
}