<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller; use App\Http\Requests\StoreListRequest; use App\Models\Contact; use App\Models\ContactList; use App\Services\ActivityLogService; use Illuminate\Http\JsonResponse;
class ContactListController extends Controller { public function __construct(private ActivityLogService $logs) {}
public function index(): JsonResponse {return response()->json(ContactList::withCount('contacts')->paginate());}
public function store(StoreListRequest $request): JsonResponse {$list=ContactList::create($request->validated());$this->logs->log('list.created',$list,null,$list->toArray(),$request);return response()->json($list,201);} 
public function show(ContactList $list): JsonResponse {return response()->json($list->load('contacts'));}
public function update(StoreListRequest $request, ContactList $list): JsonResponse {$before=$list->toArray();$list->update($request->validated());$this->logs->log('list.updated',$list,$before,$list->toArray(),$request);return response()->json($list);} 
public function destroy(ContactList $list): JsonResponse {$before=$list->toArray();$list->delete();$this->logs->log('list.deleted',$list,$before,null,request());return response()->json(status:204);} 
public function assignContact(ContactList $list, Contact $contact): JsonResponse {$list->contacts()->syncWithoutDetaching([$contact->id]);return response()->json(['message'=>'assigned']);}
public function removeContact(ContactList $list, Contact $contact): JsonResponse {$list->contacts()->detach($contact->id);return response()->json(['message'=>'removed']);}}
