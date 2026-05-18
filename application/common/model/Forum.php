<?php
namespace app\common\model;
use think\Model;

class Forum extends Model{
	public function user(){
		return $this->belongsTo('User','user_id','user_id');
	}
	public function getUser(){
		$userId = $this->getData('user_id');
		$User = User::get($userId);
		return $User;
	}
}
