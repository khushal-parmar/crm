<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\CrmNotification;

class NotificationController extends Controller
{
    public function markStaffRead()
    {
        $user = Auth::guard('web')->user();

        CrmNotification::where('is_read', false)
            ->where(function ($q) use ($user) {
                $q->where(function ($sub) use ($user) {
                    $sub->where('recipient_type', 'staff')->where('recipient_id', $user->id);
                });
                if (in_array($user->role, ['Admin', 'Manager'])) {
                    $q->orWhere('recipient_type', 'admin_manager');
                }
            })
            ->update(['is_read' => true]);

        return back();
    }

    public function markClientRead()
    {
        $clientId = Auth::guard('client')->id();

        CrmNotification::where('recipient_type', 'client')
            ->where('recipient_id', $clientId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return back();
    }
}