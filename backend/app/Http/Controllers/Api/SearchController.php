<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller; use App\Services\GlobalSearchService; use Illuminate\Http\Request;
class SearchController extends Controller { public function __construct(private GlobalSearchService $search){} public function index(Request $r){ $types=explode(',',(string)$r->query('types','contacts,campaigns,templates,lists,segments,whatsapp')); return ['data'=>$this->search->search((string)$r->query('q',''),$types,$r->user())]; }}
