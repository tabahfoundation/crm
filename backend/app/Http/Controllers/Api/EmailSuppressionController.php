<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller; use App\Http\Requests\SuppressionRequest; use App\Models\EmailSuppression; use App\Services\ActivityLogService; use Illuminate\Http\JsonResponse;
class EmailSuppressionController extends Controller { public function __construct(private ActivityLogService $logs) {}
public function index(): JsonResponse { return response()->json(EmailSuppression::latest()->paginate()); }
public function store(SuppressionRequest $r): JsonResponse { $s=EmailSuppression::create($r->validated()+['created_by'=>auth()->id()]); $this->logs->log('suppression.created',$s,null,$s->toArray(),$r); return response()->json($s,201);} public function destroy(EmailSuppression $emailSuppressionList): JsonResponse { $b=$emailSuppressionList->toArray(); $emailSuppressionList->delete(); $this->logs->log('suppression.deleted',$emailSuppressionList,$b,null,request()); return response()->json(status:204);} }
