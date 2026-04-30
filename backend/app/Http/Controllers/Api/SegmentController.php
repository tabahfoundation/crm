<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller; use App\Http\Requests\StoreSegmentRequest; use App\Models\Contact; use App\Models\Segment; use App\Services\ActivityLogService; use Illuminate\Http\JsonResponse;
class SegmentController extends Controller { public function __construct(private ActivityLogService $logs) {}
public function index(): JsonResponse {return response()->json(Segment::withCount('contacts')->paginate());}
public function store(StoreSegmentRequest $request): JsonResponse {$segment=Segment::create($request->validated());$this->logs->log('segment.created',$segment,null,$segment->toArray(),$request);return response()->json($segment,201);} 
public function show(Segment $segment): JsonResponse {return response()->json($segment->load('contacts'));}
public function update(StoreSegmentRequest $request, Segment $segment): JsonResponse {$before=$segment->toArray();$segment->update($request->validated());$this->logs->log('segment.updated',$segment,$before,$segment->toArray(),$request);return response()->json($segment);} 
public function destroy(Segment $segment): JsonResponse {$before=$segment->toArray();$segment->delete();$this->logs->log('segment.deleted',$segment,$before,null,request());return response()->json(status:204);} 
public function assignContact(Segment $segment, Contact $contact): JsonResponse {$segment->contacts()->syncWithoutDetaching([$contact->id]);return response()->json(['message'=>'assigned']);}
public function removeContact(Segment $segment, Contact $contact): JsonResponse {$segment->contacts()->detach($contact->id);return response()->json(['message'=>'removed']);}}
