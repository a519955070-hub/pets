<?php
namespace app\api\controller;

use app\common\model\User;

class ProfileController extends BaseApiController
{
    public function index()
    {
        $user = $this->requireLogin();
        if (!$user instanceof User) {
            return $user;
        }

        return $this->successResponse([
            'user' => $this->formatUser($user),
        ]);
    }
}
