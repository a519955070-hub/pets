<?php
namespace app\common\model;
use think\Model;//导入think\Model功能包

class Logs extends Model{
	//获取相对应得辅导员的信息
	public function getAdmin(){
		$adminId = $this->getData('admin_id');
		$Admin = Admin::get($adminId);
		return $Admin;
	}
}