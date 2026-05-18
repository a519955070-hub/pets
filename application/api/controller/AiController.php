<?php
namespace app\api\controller;

use app\common\service\MimoAiService;
use RuntimeException;
use think\Request;

class AiController extends BaseApiController
{
    public function recommend()
    {
        $request = Request::instance();
        if (!$request->isPost()) {
            return $this->errorResponse('Method not allowed');
        }

        $input = $this->resolveMessage($request);
        if ($input === '') {
            return $this->errorResponse('请输入养宠需求');
        }

        try {
            $data = (new MimoAiService())->recommendPets($input);
            return $this->successResponse($data, 'ok');
        } catch (RuntimeException $exception) {
            return $this->errorResponse($exception->getMessage(), [], 'AI_REQUEST_FAILED');
        }
    }

    private function resolveMessage(Request $request)
    {
        $rawContent = (string) $request->getContent();
        if ($rawContent !== '') {
            $decoded = json_decode($rawContent, true);
            if (is_array($decoded) && isset($decoded['message'])) {
                return trim((string) $decoded['message']);
            }
        }

        return trim((string) $request->post('message', ''));
    }
}
