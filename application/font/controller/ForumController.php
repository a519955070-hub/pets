<?php
namespace app\font\controller;

use app\common\model\Forum;
use app\common\model\User;
use think\Request;

class ForumController extends BaseUserController
{
    public function index()
    {
        $pageSize = 5;
        $forums = (new Forum())->with('user')->paginate($pageSize);
        $loginUser = User::get($this->userId());

        $this->assign('loginUser', $loginUser);
        $this->assign('forums', $forums);
        return $this->fetch();
    }

    public function add($Title, $Content)
    {
        if (empty(trim($Title))) {
            return $this->error('标题不能为空');
        }
        if (empty(trim($Content))) {
            return $this->error('内容不能为空');
        }
        if (mb_strlen($Title) > 100) {
            return $this->error('标题不能超过100个字符');
        }
        if (mb_strlen($Content) > 2000) {
            return $this->error('内容不能超过2000个字符');
        }

        $newForum = new Forum();
        $newForum->user_id = $this->userId();
        $newForum->forum_title = $Title;
        $newForum->forum_content = $Content;
        $newForum->creat_time = date('Y-m-d H:i:s');

        if ($newForum->save()) {
            return redirect(url('index'));
        }
        return $this->error('发送失败，请联系管理员');
    }

    public function addforum()
    {
        $id = Request::instance()->param('id/d');
        $forum = Forum::get($id);
        if (is_null($forum)) {
            return $this->error('帖子不存在');
        }
        $this->assign('Forum', $forum);
        return $this->fetch();
    }

    public function addforums($fId, $uContent)
    {
        if (empty(trim($uContent))) {
            return $this->jsonError('回复内容不能为空');
        }
        if (mb_strlen($uContent) > 2000) {
            return $this->jsonError('回复内容不能超过2000个字符');
        }

        $newForum = new Forum();
        $newForum->user_id = $this->userId();
        $newForum->forum_title = '回复';
        $newForum->forum_content = $uContent;
        $newForum->creat_time = date('Y-m-d H:i:s');

        if ($newForum->save()) {
            return $this->jsonSuccess('回复成功');
        }
        return $this->jsonError('回复失败，请联系管理员');
    }
}
