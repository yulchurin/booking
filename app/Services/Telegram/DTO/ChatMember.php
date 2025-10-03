<?php

namespace App\Services\Telegram\DTO;

use Spatie\LaravelData\Data;

class ChatMember extends Data
{
    public function __construct(
        public readonly ?TgUpdateMessageFrom $user = null,
        public readonly ?string $status = null,
        public readonly ?bool $can_be_edited = null,
        public readonly ?bool $can_manage_chat = null,
        public readonly ?bool $can_change_info = null,
        public readonly ?bool $can_post_messages = null,
        public readonly ?bool $can_edit_messages = null,
        public readonly ?bool $can_delete_messages = null,
        public readonly ?bool $can_invite_users = null,
        public readonly ?bool $can_restrict_members = null,
        public readonly ?bool $can_promote_members = null,
        public readonly ?bool $can_manage_video_chats = null,
        public readonly ?bool $can_post_stories = null,
        public readonly ?bool $can_edit_stories = null,
        public readonly ?bool $can_delete_stories = null,
        public readonly ?bool $is_anonymous = null,
        public readonly ?bool $can_manage_voice_chats = null,
    ) {}
}
