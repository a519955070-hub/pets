<?php
namespace app\font\controller;
use think\Controller;

class AiController extends Controller
{
    public function index(){
        return $this->fetch();
    }
}
