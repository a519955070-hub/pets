<?php
namespace app\api\controller;

use app\common\service\ApiTokenService;
use app\common\model\User;
use think\Controller;
use think\exception\HttpResponseException;
use think\Request;

abstract class BaseApiController extends Controller
{
    protected $resolvedUser;
    protected $resolvedToken;
    protected $resolvedAuthMode = 'guest';
    protected $authResolved = false;

    protected function _initialize()
    {
        parent::_initialize();

        $request = Request::instance();
        $origin = (string) $request->header('origin', '');

        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
        header('Access-Control-Max-Age: 86400');

        if ($origin !== '') {
            header('Access-Control-Allow-Origin: ' . $origin);
            header('Access-Control-Allow-Credentials: true');
            header('Vary: Origin');
        } else {
            header('Access-Control-Allow-Origin: *');
        }

        if ($request->isOptions()) {
            throw new HttpResponseException(response('', 204));
        }
    }

    protected function successResponse($data = [], $msg = 'success')
    {
        return json([
            'code' => 1,
            'msg' => $msg,
            'data' => $data,
        ]);
    }

    protected function errorResponse($msg = 'error', $data = [], $errCode = '')
    {
        return json([
            'code' => 0,
            'msg' => $msg,
            'data' => $data,
            'errCode' => (string) $errCode,
        ]);
    }

    protected function userId()
    {
        $user = $this->currentUser();
        return $user instanceof User ? (int) $user->getData('user_id') : 0;
    }

    protected function currentUser()
    {
        if ($this->authResolved) {
            return $this->resolvedUser;
        }

        $this->authResolved = true;
        $request = Request::instance();
        $token = $this->extractBearerToken($request);

        if ($token !== '') {
            $user = (new ApiTokenService())->resolveUserByToken($token);
            if ($user instanceof User) {
                $this->resolvedUser = $user;
                $this->resolvedToken = $token;
                $this->resolvedAuthMode = 'token';
                return $this->resolvedUser;
            }
        }

        $userId = (int) session('usersId');
        if (!empty($userId)) {
            $user = User::get($userId);
            if ($user instanceof User) {
                $this->resolvedUser = $user;
                $this->resolvedAuthMode = 'session';
                return $this->resolvedUser;
            }
        }

        $this->resolvedUser = null;
        $this->resolvedToken = $token !== '' ? $token : null;
        return null;
    }

    protected function requireLogin()
    {
        $user = $this->currentUser();
        if (is_null($user)) {
            return $this->errorResponse('Please login first', [], 'AUTH_REQUIRED');
        }

        return $user;
    }

    protected function currentToken()
    {
        $this->currentUser();
        return $this->resolvedToken;
    }

    protected function authMode()
    {
        $this->currentUser();
        return $this->resolvedAuthMode;
    }

    protected function formatUser(User $user)
    {
        return [
            'id' => (int) $user->getData('user_id'),
            'name' => (string) $user->getData('user_name'),
            'sex' => (string) $user->getData('user_sex'),
            'email' => (string) $user->getData('user_email'),
            'phone' => (string) $user->getData('user_phone'),
            'account' => (string) $user->getData('user_account'),
            'balance' => (float) $user->getData('user_balance'),
            'createdAt' => (string) $user->getData('creat_time'),
            'updatedAt' => (string) $user->getData('update_time'),
        ];
    }

    private function extractBearerToken(Request $request)
    {
        $authorization = trim((string) $request->header('authorization', ''));
        if ($authorization !== '' && preg_match('/^Bearer\s+(.+)$/i', $authorization, $matches)) {
            return trim($matches[1]);
        }

        $token = trim((string) $request->param('access_token', ''));
        return $token;
    }
}
