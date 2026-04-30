<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller; use App\Models\ActivityLog; use Illuminate\Http\JsonResponse;
class ActivityLogController extends Controller { public function index(): JsonResponse { return response()->json(ActivityLog::latest()->paginate()); }}
