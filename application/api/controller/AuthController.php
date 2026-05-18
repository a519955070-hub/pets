<?php
namespace app\api\controller;

use app\common\model\User;
use app\common\service\ApiTokenService;
use think\Request;

class AuthController extends BaseApiController
{
    public function login()
    {
        $request = Request::instance();
        $userAccount = trim((string) $request->post('userAccount', ''));
        $userPwd = (string) $request->post('userPwd', '');

        if ($userAccount === '' || $userPwd === '') {
            return $this->errorResponse('userAccount and userPwd are required');
        }

        $user = User::get(['user_account' => $userAccount]);
        if (is_null($user)) {
            return $this->errorResponse('User does not exist');
        }

        if (!password_verify($userPwd, (string) $user->getData('user_pwd'))) {
            return $this->errorResponse('Password is incorrect');
        }

        session('usersId', (int) $user->getData('user_id'));
        $tokenPayload = (new ApiTokenService())->issueToken($user);

        return $this->successResponse([
            'user' => $this->formatUser($user),
            'auth' => [
                'mode' => 'token',
                'token' => $tokenPayload['token'],
                'expiresAt' => $tokenPayload['expiresAt'],
                'expiresIn' => $tokenPayload['expiresIn'],
                'sessionFallback' => true,
            ],
        ], 'Login successful');
    }

    public function me()
    {
        $user = $this->requireLogin();
        if (!$user instanceof User) {
            return $user;
        }

        return $this->successResponse([
            'user' => $this->formatUser($user),
            'auth' => [
                'mode' => $this->authMode(),
                'token' => $this->currentToken(),
            ],
        ]);
    }

    public function logout()
    {
        $token = $this->currentToken();
        if (!empty($token)) {
            (new ApiTokenService())->revokeToken($token);
        }

        session('usersId', null);
        return $this->successResponse([
            'auth' => [
                'mode' => 'guest',
                'tokenRevoked' => !empty($token),
            ],
        ], 'Logout successful');
    }
}
