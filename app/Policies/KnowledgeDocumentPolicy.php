<?php

namespace App\Policies;

use App\Models\User;

class KnowledgeDocumentPolicy
{
    public function viewPanel(User $user): bool
    {
        return $user->can('knowledge.view');
    }

    public function ingest(User $user): bool
    {
        return $user->can('knowledge.ingest');
    }

    public function ask(User $user): bool
    {
        return $user->can('knowledge.ask');
    }

    public function manageSettings(User $user): bool
    {
        return $user->can('settings.manage');
    }
}
