<?php
namespace app\index\controller;

use app\common\model\Logs;
use think\Db;

class LogsController extends BaseAdminController
{
    public function index()
    {
        $pageSize = 5;
        $logs = (new Logs())->paginate($pageSize);

        $this->assign('logs', $logs);
        $this->assign('total', Db::table('t_logs')->count());
        $this->assign('today', Db::table('t_logs')->whereTime('creat_time', 'today')->count());
        return $this->fetch();
    }
}
