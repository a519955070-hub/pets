<?php
namespace app\font\controller;
use think\Controller;
use app\common\model\Photos;


class PetphotosController extends Controller
{
	public function index(){
		$photos = (new Photos)->select();
		$groups = [];
		foreach ($photos as $p) {
			$groups[$p->breed_group][] = $p;
		}
		$this->assign('groups', $groups);
		return $this->fetch();
	}
}
