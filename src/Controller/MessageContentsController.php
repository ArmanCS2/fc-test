<?php
declare(strict_types=1);

namespace App\Controller;

class MessageContentsController extends AppController
{
    private function requireAuth(): ?int
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            $this->jsonFail('please login');
            return null;
        }
        return (int)$identity->get('id');
    }

    public function messageContent()
    {
        $userId = $this->requireAuth();
        if (!$userId) {
            return;
        }

        $messageId = (int)$this->request->getData('messageId');
        $messagesTable = $this->fetchTable('Messages');
        if (!$messagesTable->userCanAccess($userId, $messageId)) {
            $this->jsonFail('Message does not exist or you do not have access to it');
            return;
        }

        $data = $this->fetchTable('MessageContents')->threadForMessage($messageId);
        $this->jsonSuccess($data);
    }

    public function reply()
    {
        $userId = $this->requireAuth();
        if (!$userId) {
            return;
        }

        $messageId = (int)$this->request->getData('messageId');
        $content = strip_tags((string)$this->request->getData('content'), '<html><span><p><a>');
        $messagesTable = $this->fetchTable('Messages');

        $message = $messagesTable->find()
            ->select(['id', 'subject', 'sender_user_id', 'receiver_user_id'])
            ->where([
                'id' => $messageId,
                'OR' => [
                    ['sender_user_id' => $userId, 'senderstate IN' => [0, 1]],
                    ['receiver_user_id' => $userId, 'receiverstate IN' => [0, 1]],
                ],
            ])
            ->enableHydration(false)
            ->first();

        if (!$message || trim($content) === '') {
            $this->jsonFail('Message does not exist, you do not have access to it, or content is empty');
            return;
        }

        $time = time();
        $senderUserId = (int)$message['sender_user_id'];
        $receiverUserId = (int)$message['receiver_user_id'];

        if ($userId === $senderUserId) {
            $senderState = 1;
            $receiverState = 0;
        } else {
            $senderState = 0;
            $receiverState = 1;
        }

        $contentsTable = $this->fetchTable('MessageContents');
        $entity = $contentsTable->save($contentsTable->newEntity([
            'user_id'    => $userId,
            'message_id' => $messageId,
            'content'    => $content,
            'date'       => $time,
        ]));

        $messagesTable->updateStatesAfterReply($messageId, $senderState, $receiverState, $time);

        $targetUserId = $userId === $senderUserId ? $receiverUserId : $senderUserId;
        (new \App\Service\PushNotificationService())->sendNewMessagePush(
            $targetUserId,
            (string)$message['subject'],
            $content
        );

        $this->jsonSuccess($entity ? (int)$entity->id : null);
    }
}
