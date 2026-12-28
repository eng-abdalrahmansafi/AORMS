<?php

namespace App\Http\Controllers;

use App\Exceptions\BusinessRuleException;
use App\Services\MasterDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class TrashController extends Controller
{
    public function __construct(private readonly MasterDataService $service)
    {
    }

    /** UC-12: السجلات المحذوفة */
    public function index(Request $request): View
    {
        $type = $request->string('type')->value();
        $type = isset(MasterDataService::TYPES[$type]) ? $type : null;

        $all = $this->service->listDeleted($type, $request->string('q')->trim()->value());
        $page = LengthAwarePaginator::resolveCurrentPage();

        $items = new LengthAwarePaginator($all->forPage($page, 10), $all->count(), 10, $page, [
            'path'  => $request->url(),
            'query' => $request->query(),
        ]);

        return view('trash', ['items' => $items, 'types' => MasterDataService::TYPES]);
    }

    public function restore(string $type, int $id): RedirectResponse
    {
        try {
            $this->service->restore($type, $id);
        } catch (BusinessRuleException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('status', 'تم استرجاع السجل بنجاح.');
    }
}
