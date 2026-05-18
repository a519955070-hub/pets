<?php
namespace app\common\service;

use think\Request;

class UploadService
{
    public function uploadImage($field = 'image', $dir = 'imgs', $required = true)
    {
        $file = Request::instance()->file($field);
        if (!$file) {
            if ($required) {
                return ['ok' => false, 'message' => '请上传图片'];
            }
            return ['ok' => true, 'path' => null];
        }

        $info = $file->move(ROOT_PATH . 'public' . DS . $dir, '');
        if (!$info) {
            return ['ok' => false, 'message' => $file->getError() ?: '图片上传失败'];
        }

        return [
            'ok'   => true,
            'path' => str_replace(DS, '/', $info->getSaveName()),
        ];
    }
}
