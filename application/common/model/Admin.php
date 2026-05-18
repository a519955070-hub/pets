<?php
namespace app\common\model;
use think\Model;//导入think\Model类

//model在我们文件头中，起到了一个提前导入的作用
class Admin extends Model{
	
	
	static public function sessionNull(){
		//销毁session中数据
		session('adminId',null);
		return true;
	}
	
	
	
}
