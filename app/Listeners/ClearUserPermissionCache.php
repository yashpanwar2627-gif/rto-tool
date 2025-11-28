<?php

namespace App\Listeners;

use App\Events\UserRoleChanged;
use Illuminate\Support\Facades\Cache;

class ClearUserPermissionCache
{
    /**
     * Handle the event.
     */
    public function handle(UserRoleChanged $event): void
    {
        // Clear any cached permissions for this user
        Cache::forget("user_permissions_{$event->user->id}");
        
        // If the user is currently logged in, their permissions will be
        // recalculated on the next request since we fetch from the database
    }
}
