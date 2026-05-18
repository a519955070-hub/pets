<?php
namespace app\common\service;

use app\common\model\Logs;

class LogService
{
    /**
     * 记录操作日志
     * @param int $adminId 管理员ID
     * @param string $message 操作描述
     * @param string $target 操作对象名称
     * @return bool
     */
    public static function record($adminId, $message, $target = '')
    {
        $log = new Logs();
        $log->admin_id = $adminId;
        $log->play_msg = $message;
        $log->beuser_name = $target;
        $log->creat_time = date('Y-m-d H:i:s');
        return $log->save();
    }
}
