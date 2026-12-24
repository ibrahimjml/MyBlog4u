<?php

namespace App\Http\Controllers\Admin;

use App\Enums\NotificationType;
use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Services\Admin\NotificationService;

class NotificationsController extends Controller
{
    public function notifications(NotificationService $service)
    {
    $sortoption = request()->get('sort');
    $filtertype = request()->get('type');

    $data = $service->sortNotifications($sortoption,$filtertype);
    return view('admin.notifications.admin-notifications', [
      'notifiedUsers'=>$data['notifiedUsers'],
      'notifications'=>$data['notifications'],
      'unreadCount'=>$data['unreadCount'],
    ]);
    }

    public function markasread($id){

      $notification = Notification::findOrFail($id);

    if (is_null($notification->read_at)) {
        $notification->markAsRead();
    }

    $data = $notification->data;
    $type = $data['type'] ?? null;
    
    
    $username = collect($data)
        ->first(fn($val, $key) => str_contains($key, 'username'));
  
    $postTypes = array_map(
        fn($e) => $e->value,
        array_merge(NotificationType::postRelated(), NotificationType::system())
    );

    $userTypes = array_map(fn($e) => $e->value, NotificationType::userRelated());

    if (in_array($type, $postTypes, true)) {
        return to_route('single.post', $data['post_link']);
    } elseif (in_array($type, $userTypes, true)) {
        return to_route('profile.home', $username);
    }

    return back();

    }
}
