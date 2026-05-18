<?php
namespace app\api\controller;

class IndexController extends BaseApiController
{
    public function index()
    {
        return $this->successResponse([
            'module' => 'api',
            'status' => 'ready',
            'authMode' => 'session',
            'nextStep' => 'upgrade to token auth for mobile app',
            'examples' => [
                '/api/auth/login',
                '/api/auth/me',
                '/api/catalog/home',
                '/api/catalog/goods',
                '/api/catalog/pets',
                '/api/orders/index',
                '/api/profile/index',
            ],
        ], 'API module is ready');
    }

    public function ping()
    {
        return $this->successResponse([
            'pong' => true,
            'time' => date('Y-m-d H:i:s'),
        ]);
    }
}
