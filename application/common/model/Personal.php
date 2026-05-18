<?php
namespace app\common\model;
use think\Model;//导入think\Model功能包

class Personal extends Model{
	//获取相对应得辅导员的信息
	public function getUser(){
		$userId = $this->getData('user_id');
		$User = User::get($userId);
		return $User;
	}
}