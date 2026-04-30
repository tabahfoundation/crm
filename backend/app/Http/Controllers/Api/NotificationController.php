<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller; use Illuminate\Http\Request;
class NotificationController extends Controller {
public function index(Request $r){ return $r->user()->notifications()->latest()->paginate(); }
public function unreadCount(Request $r){ return ['unread_count'=>$r->user()->unreadNotifications()->count()]; }
public function markRead(Request $r, string $id){ $n=$r->user()->notifications()->findOrFail($id); $n->markAsRead(); return ['ok'=>true]; }
public function markAllRead(Request $r){ $r->user()->unreadNotifications->markAsRead(); return ['ok'=>true]; }
public function destroy(Request $r, string $id){ $r->user()->notifications()->where('id',$id)->delete(); return response()->noContent(); }
}
