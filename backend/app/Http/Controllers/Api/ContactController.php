<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller; use App\Http\Requests\StoreContactRequest; use App\Http\Requests\UpdateContactRequest; use App\Models\Contact; use App\Services\ActivityLogService; use Illuminate\Http\JsonResponse;
class ContactController extends Controller { public function __construct(private ActivityLogService $logs) {}
public function index(): JsonResponse { return response()->json(Contact::with(['emails','phones'])->paginate()); }
public function store(StoreContactRequest $request): JsonResponse { $contact=Contact::create($request->validated()+['created_by'=>auth()->id(),'updated_by'=>auth()->id()]); foreach($request->input('emails',[]) as $email){$contact->emails()->create(['email'=>$email,'email_normalized'=>strtolower($email)]);} foreach($request->input('phones',[]) as $phone){$contact->phones()->create(['phone'=>$phone,'phone_e164'=>$phone]);} $this->logs->log('contact.created',$contact,null,$contact->toArray(),$request); return response()->json($contact->load(['emails','phones']),201);} 
public function show(Contact $contact): JsonResponse { return response()->json($contact->load(['emails','phones'])); }
public function update(UpdateContactRequest $request, Contact $contact): JsonResponse { $before=$contact->toArray(); $contact->update($request->validated()+['updated_by'=>auth()->id()]); $this->logs->log('contact.updated',$contact,$before,$contact->fresh()->toArray(),$request); return response()->json($contact->fresh()->load(['emails','phones'])); }
public function destroy(Contact $contact): JsonResponse { $before=$contact->toArray(); $contact->delete(); $this->logs->log('contact.soft_deleted',$contact,$before,null,request()); return response()->json(status:204); }
public function restore(int $contact): JsonResponse { $model=Contact::withTrashed()->findOrFail($contact); $model->restore(); $this->logs->log('contact.restored',$model,null,$model->toArray(),request()); return response()->json($model); }}
