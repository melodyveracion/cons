<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Ppmp;
use App\Models\PpmpItem;
use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class UnitController extends Controller
{
    public function index()
    {
        $purchaseRequests = $this->purchaseRequestQuery()
            ->where('purchase_requests.user_id', Auth::id())
            ->orderByDesc('purchase_requests.id')
            ->get();

        return view('unit.purchase_requests.index', compact('purchaseRequests'));
    }

    public function create(Request $request)
    {
        $approvedPpmps = Ppmp::query()
            ->where('user_id', Auth::id())
            ->where('status', 'Approved')
            ->orderByDesc('fiscal_year')
            ->orderByDesc('id')
            ->get();

        $selectedPpmpId = (int) ($request->input('ppmp_id') ?: ($approvedPpmps->first()->id ?? 0));
        $selectedPpmp = $approvedPpmps->firstWhere('id', $selectedPpmpId);

        return view('unit.purchase_requests.create', [
            'departmentName' => $this->departmentName(Auth::user()->department_unit_id),
            'fundSourceName' => $this->fundSourceName(Auth::user()->fund_source_id),
            'approvedPpmps' => $approvedPpmps,
            'selectedPpmp' => $selectedPpmp,
            'sourceItems' => $selectedPpmp ? $this->availablePpmpItems($selectedPpmp->id) : collect(),
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'ppmp_id' => 'required|integer',
            'purpose' => 'required|string|max:1000',
            'requested_quantities' => 'required|array',
        ]);

        $ppmp = Ppmp::query()
            ->where('user_id', $user->id)
            ->where('status', 'Approved')
            ->findOrFail($request->ppmp_id);

        $selectedItems = $this->extractRequestedItems(
            $ppmp->id,
            $request->input('requested_quantities', []),
            null
        );

        if ($selectedItems->isEmpty()) {
            return back()->withErrors([
                'requested_quantities' => 'Enter at least one quantity from the approved PPMP items.',
            ])->withInput();
        }

        $purchaseRequest = PurchaseRequest::create([
            'user_id' => $user->id,
            'department_unit_id' => $user->department_unit_id,
            'fund_source_id' => $user->fund_source_id,
            'ppmp_id' => $ppmp->id,
            'purpose' => $request->purpose,
            'status' => 'Draft',
        ]);

        foreach ($selectedItems as $item) {
            PurchaseRequestItem::create($item + [
                'purchase_request_id' => $purchaseRequest->id,
            ]);
        }

        return redirect()
            ->route('unit.pr.show', $purchaseRequest->id)
            ->with('success', 'Purchase request created successfully.');
    }

    public function show($id)
    {
        $purchaseRequest = $this->findOwnedPurchaseRequest($id);
        $items = $this->purchaseRequestItems($purchaseRequest->id);

        return view('unit.purchase_requests.show', [
            'purchaseRequest' => $purchaseRequest,
            'items' => $items,
            'departmentName' => $this->departmentName($purchaseRequest->department_unit_id),
            'fundSourceName' => $this->fundSourceName($purchaseRequest->fund_source_id),
        ]);
    }

    public function print($id)
    {
        $purchaseRequest = $this->findOwnedPurchaseRequest($id);
        $items = $this->purchaseRequestItems($purchaseRequest->id);
        $reviewer = $purchaseRequest->reviewed_by ? User::find($purchaseRequest->reviewed_by) : null;
        $isApprovedState = in_array($purchaseRequest->status, ['Approved', 'Confirmed', 'Completed'], true);

        return view('prints.purchase-request', [
            'purchaseRequest' => $purchaseRequest,
            'items' => $items,
            'departmentName' => $purchaseRequest->department_name ?: $this->departmentName($purchaseRequest->department_unit_id),
            'fundSourceName' => $purchaseRequest->fund_source_name ?: $this->fundSourceName($purchaseRequest->fund_source_id),
            'requesterName' => Auth::user()->name,
            'requesterDesignation' => $purchaseRequest->department_name ?: 'Unit / College Requesting Office',
            'approverName' => $isApprovedState ? $reviewer?->name : null,
            'approverDesignation' => $isApprovedState && $reviewer ? ucfirst((string) $reviewer->role) : null,
            'documentDate' => $purchaseRequest->submitted_at ?: $purchaseRequest->created_at,
            'prNumber' => $this->formattedPurchaseRequestNumber($purchaseRequest),
            'responsibilityCenterCode' => $purchaseRequest->ppmp_id
                ? 'PPMP-' . str_pad((string) $purchaseRequest->ppmp_id, 3, '0', STR_PAD_LEFT)
                : null,
        ]);
    }

    public function edit($id)
    {
        $purchaseRequest = $this->findOwnedPurchaseRequest($id);
        $this->ensureEditableRequest($purchaseRequest->status);

        $approvedPpmps = Ppmp::query()
            ->where('user_id', Auth::id())
            ->where('status', 'Approved')
            ->orderByDesc('fiscal_year')
            ->orderByDesc('id')
            ->get();

        $selectedPpmp = $approvedPpmps->firstWhere('id', $purchaseRequest->ppmp_id);
        $currentQuantities = PurchaseRequestItem::query()
            ->where('purchase_request_id', $purchaseRequest->id)
            ->pluck('quantity', 'ppmp_item_id')
            ->toArray();

        return view('unit.purchase_requests.edit', [
            'purchaseRequest' => $purchaseRequest,
            'approvedPpmps' => $approvedPpmps,
            'selectedPpmp' => $selectedPpmp,
            'sourceItems' => $selectedPpmp
                ? $this->availablePpmpItems($selectedPpmp->id, $purchaseRequest->id, $currentQuantities)
                : collect(),
            'departmentName' => $this->departmentName($purchaseRequest->department_unit_id),
            'fundSourceName' => $this->fundSourceName($purchaseRequest->fund_source_id),
        ]);
    }

    public function update(Request $request, $id)
    {
        $purchaseRequest = PurchaseRequest::where('user_id', Auth::id())->findOrFail($id);
        $this->ensureEditableRequest($purchaseRequest->status);

        $request->validate([
            'ppmp_id' => 'required|integer',
            'purpose' => 'required|string|max:1000',
            'requested_quantities' => 'required|array',
        ]);

        $ppmp = Ppmp::query()
            ->where('user_id', Auth::id())
            ->where('status', 'Approved')
            ->findOrFail($request->ppmp_id);

        $selectedItems = $this->extractRequestedItems(
            $ppmp->id,
            $request->input('requested_quantities', []),
            $purchaseRequest->id
        );

        if ($selectedItems->isEmpty()) {
            return back()->withErrors([
                'requested_quantities' => 'Enter at least one quantity from the approved PPMP items.',
            ])->withInput();
        }

        $purchaseRequest->update([
            'department_unit_id' => Auth::user()->department_unit_id,
            'fund_source_id' => Auth::user()->fund_source_id,
            'ppmp_id' => $ppmp->id,
            'purpose' => $request->purpose,
        ]);

        PurchaseRequestItem::where('purchase_request_id', $purchaseRequest->id)->delete();

        foreach ($selectedItems as $item) {
            PurchaseRequestItem::create($item + [
                'purchase_request_id' => $purchaseRequest->id,
            ]);
        }

        return redirect()
            ->route('unit.pr.show', $purchaseRequest->id)
            ->with('success', 'Purchase request updated successfully.');
    }

    public function submit($id)
    {
        $purchaseRequest = PurchaseRequest::where('user_id', Auth::id())->findOrFail($id);
        $this->ensureEditableRequest($purchaseRequest->status);

        $items = PurchaseRequestItem::query()
            ->where('purchase_request_id', $purchaseRequest->id)
            ->get();

        if ($items->isEmpty()) {
            return back()->withErrors([
                'error' => 'Add at least one purchase request item before submitting.',
            ]);
        }

        foreach ($items as $item) {
            if (!$item->ppmp_item_id) {
                continue;
            }

            $sourceItem = PpmpItem::find($item->ppmp_item_id);
            if (!$sourceItem) {
                return back()->withErrors([
                    'error' => 'One or more source PPMP items could not be found.',
                ]);
            }

            $remaining = $this->remainingMetrics($sourceItem->id, $purchaseRequest->id);
            if ($item->quantity > $remaining['remaining_quantity']) {
                return back()->withErrors([
                    'error' => 'Purchase request #' . $purchaseRequest->id . ' exceeds the remaining quantity for ' . $this->ppmpItemLabel($sourceItem) . '.',
                ]);
            }
        }

        $purchaseRequest->update([
            'status' => 'Submitted',
            'submitted_at' => now(),
            'confirmed_at' => null,
            'review_remarks' => null,
            'reviewed_by' => null,
            'reviewed_at' => null,
        ]);

        $this->notifyReviewers(
            $purchaseRequest,
            'Purchase Request Submitted',
            'Purchase request #' . $purchaseRequest->id . ' was submitted by ' . Auth::user()->name . ' for review.'
        );

        return redirect()
            ->route('unit.pr.show', $purchaseRequest->id)
            ->with('success', 'Purchase request submitted for admin review.');
    }

    public function requestCorrection(Request $request, $id)
    {
        $purchaseRequest = PurchaseRequest::where('user_id', Auth::id())->findOrFail($id);

        if ($purchaseRequest->status !== 'Approved') {
            return back()->withErrors([
                'error' => 'Only approved purchase requests can be returned to admin for correction.',
            ]);
        }

        $request->validate([
            'reason' => 'required|string|max:1000',
        ]);

        $purchaseRequest->update([
            'status' => 'Submitted',
            'confirmed_at' => null,
            'review_remarks' => 'Correction requested by unit: ' . $request->reason,
            'reviewed_by' => null,
            'reviewed_at' => null,
        ]);

        $this->notifyReviewers(
            $purchaseRequest,
            'Purchase Request Correction Requested',
            'Purchase request #' . $purchaseRequest->id . ' was returned by ' . Auth::user()->name . ' for correction. Reason: ' . $request->reason
        );

        return redirect()
            ->route('unit.pr.show', $purchaseRequest->id)
            ->with('success', 'Purchase request returned to admin for correction.');
    }

    public function confirm($id)
    {
        $purchaseRequest = PurchaseRequest::where('user_id', Auth::id())->findOrFail($id);

        if ($purchaseRequest->status !== 'Approved') {
            return back()->withErrors([
                'error' => 'Only approved purchase requests can be confirmed.',
            ]);
        }

        $items = PurchaseRequestItem::query()
            ->where('purchase_request_id', $purchaseRequest->id)
            ->get();

        if ($items->isEmpty()) {
            return back()->withErrors([
                'error' => 'No purchase request items were found to confirm.',
            ]);
        }

        foreach ($items as $item) {
            if (!$item->ppmp_item_id) {
                continue;
            }

            $sourceItem = PpmpItem::find($item->ppmp_item_id);
            if (!$sourceItem) {
                return back()->withErrors([
                    'error' => 'One or more source PPMP items could not be found.',
                ]);
            }

            $remaining = $this->remainingMetrics($sourceItem->id, $purchaseRequest->id);
            if ($item->quantity > $remaining['remaining_quantity']) {
                return back()->withErrors([
                    'error' => 'The remaining PPMP balance for ' . $this->ppmpItemLabel($sourceItem) . ' is no longer enough to confirm this request.',
                ]);
            }
        }

        $purchaseRequest->update([
            'status' => 'Confirmed',
            'confirmed_at' => now(),
        ]);

        $this->notifyBacUsers(
            $purchaseRequest,
            'Purchase Request Confirmed',
            'Purchase request #' . $purchaseRequest->id . ' was confirmed by ' . Auth::user()->name . ' and is ready for BAC processing.'
        );

        return redirect()
            ->route('unit.pr.show', $purchaseRequest->id)
            ->with('success', 'Purchase request confirmed and forwarded to BAC.');
    }

    public function viewRemainingItems(Request $request)
    {
        $approvedPpmps = Ppmp::query()
            ->where('user_id', Auth::id())
            ->where('status', 'Approved')
            ->orderByDesc('fiscal_year')
            ->orderByDesc('id')
            ->get();

        $selectedPpmpId = $request->filled('ppmp_id') ? (int) $request->ppmp_id : null;

        $items = PpmpItem::query()
            ->join('ppmps', 'ppmp_items.ppmp_id', '=', 'ppmps.id')
            ->leftJoin('categories', 'ppmp_items.category_id', '=', 'categories.id')
            ->where('ppmps.user_id', Auth::id())
            ->where('ppmps.status', 'Approved')
            ->when($selectedPpmpId, function ($query) use ($selectedPpmpId) {
                $query->where('ppmps.id', $selectedPpmpId);
            })
            ->select(
                'ppmp_items.*',
                'ppmps.id as ppmp_reference',
                'ppmps.status as ppmp_status',
                'ppmps.fiscal_year',
                'categories.name as category_name'
            )
            ->orderByDesc('ppmp_items.id')
            ->get()
            ->map(function ($item) {
                $remaining = $this->remainingMetrics($item->id);
                $item->used_quantity = $remaining['used_quantity'];
                $item->used_budget = $remaining['used_budget'];
                $item->remaining_quantity = $remaining['remaining_quantity'];
                $item->remaining_budget = $remaining['remaining_budget'];

                return $item;
            });

        return view('unit.ppmp.remaining', [
            'items' => $items,
            'approvedPpmps' => $approvedPpmps,
            'selectedPpmpId' => $selectedPpmpId,
        ]);
    }

    public function history()
    {
        $purchaseRequests = $this->purchaseRequestQuery()
            ->where('purchase_requests.user_id', Auth::id())
            ->where('purchase_requests.status', 'Completed')
            ->orderByDesc('purchase_requests.id')
            ->get();

        return view('unit.purchase_requests.history', compact('purchaseRequests'));
    }

    public function profile()
    {
        return view('unit.profile', [
            'departmentName' => $this->departmentName(Auth::user()->department_unit_id),
            'fundSourceName' => $this->fundSourceName(Auth::user()->fund_source_id),
        ]);
    }

    private function findOwnedPurchaseRequest($id)
    {
        return $this->purchaseRequestQuery()
            ->where('purchase_requests.user_id', Auth::id())
            ->where('purchase_requests.id', $id)
            ->firstOrFail();
    }

    private function purchaseRequestQuery()
    {
        return PurchaseRequest::query()
            ->leftJoin('department_units', 'purchase_requests.department_unit_id', '=', 'department_units.id')
            ->leftJoin('fund_sources', 'purchase_requests.fund_source_id', '=', 'fund_sources.id')
            ->select(
                'purchase_requests.*',
                'department_units.name as department_name',
                'fund_sources.name as fund_source_name',
                DB::raw('(select count(*) from purchase_request_items where purchase_request_items.purchase_request_id = purchase_requests.id) as items_count'),
                DB::raw('(select coalesce(sum(purchase_request_items.estimated_budget), 0) from purchase_request_items where purchase_request_items.purchase_request_id = purchase_requests.id) as total_estimated_budget')
            );
    }

    private function purchaseRequestItems(int $purchaseRequestId)
    {
        return PurchaseRequestItem::query()
            ->leftJoin('categories', 'purchase_request_items.category_id', '=', 'categories.id')
            ->leftJoin('ppmp_items', 'purchase_request_items.ppmp_item_id', '=', 'ppmp_items.id')
            ->select(
                'purchase_request_items.*',
                'categories.name as category_name',
                'ppmp_items.item_name as source_item_name'
            )
            ->where('purchase_request_id', $purchaseRequestId)
            ->orderBy('purchase_request_items.id')
            ->get();
    }

    private function departmentName($id): ?string
    {
        if (!$id) {
            return null;
        }

        return DB::table('department_units')->where('id', $id)->value('name');
    }

    private function fundSourceName($id): ?string
    {
        if (!$id) {
            return null;
        }

        return DB::table('fund_sources')->where('id', $id)->value('name');
    }

    private function availablePpmpItems(int $ppmpId, ?int $excludeRequestId = null, array $currentQuantities = [])
    {
        return PpmpItem::query()
            ->leftJoin('categories', 'ppmp_items.category_id', '=', 'categories.id')
            ->where('ppmp_items.ppmp_id', $ppmpId)
            ->select('ppmp_items.*', 'categories.name as category_name')
            ->orderBy('ppmp_items.id')
            ->get()
            ->map(function ($item) use ($excludeRequestId, $currentQuantities) {
                $remaining = $this->remainingMetrics($item->id, $excludeRequestId);
                $item->used_quantity = $remaining['used_quantity'];
                $item->used_budget = $remaining['used_budget'];
                $item->remaining_quantity = $remaining['remaining_quantity'];
                $item->remaining_budget = $remaining['remaining_budget'];
                $item->selected_quantity = (int) ($currentQuantities[$item->id] ?? 0);

                return $item;
            })
            ->filter(function ($item) {
                return $item->remaining_quantity > 0 || $item->selected_quantity > 0;
            })
            ->values();
    }

    private function extractRequestedItems(int $ppmpId, array $requestedQuantities, ?int $excludeRequestId)
    {
        $selectedItems = collect();
        $sourceItems = $this->availablePpmpItems($ppmpId, $excludeRequestId);

        foreach ($sourceItems as $sourceItem) {
            $requestedQuantity = (int) ($requestedQuantities[$sourceItem->id] ?? 0);

            if ($requestedQuantity <= 0) {
                continue;
            }

            if ($requestedQuantity > $sourceItem->remaining_quantity) {
                throw ValidationException::withMessages([
                    'requested_quantities' => 'Requested quantity for ' . $this->ppmpItemLabel($sourceItem) . ' exceeds the remaining quantity.',
                ]);
            }

            $estimatedBudget = $requestedQuantity * (float) $sourceItem->unit_cost;

            $selectedItems->push([
                'ppmp_item_id' => $sourceItem->id,
                'category_id' => $sourceItem->category_id,
                'item_name' => $sourceItem->item_name ?: $sourceItem->description,
                'specifications' => $sourceItem->specifications,
                'unit' => $sourceItem->unit,
                'quantity' => $requestedQuantity,
                'unit_price' => $sourceItem->unit_cost,
                'q1_total_cost' => 0,
                'q2_total_cost' => 0,
                'q3_total_cost' => 0,
                'q4_total_cost' => 0,
                'mode_of_procurement' => $sourceItem->mode_of_procurement ?: 'N/A',
                'estimated_budget' => $estimatedBudget,
                'jan' => 0,
                'feb' => 0,
                'mar' => 0,
                'apr' => 0,
                'may' => 0,
                'jun' => 0,
                'jul' => 0,
                'aug' => 0,
                'sep' => 0,
                'oct' => 0,
                'nov' => 0,
                'dec' => 0,
            ]);
        }

        return $selectedItems;
    }

    private function remainingMetrics(int $ppmpItemId, ?int $excludeRequestId = null): array
    {
        $ppmpItem = PpmpItem::findOrFail($ppmpItemId);

        $query = PurchaseRequestItem::query()
            ->join('purchase_requests', 'purchase_request_items.purchase_request_id', '=', 'purchase_requests.id')
            ->where('purchase_request_items.ppmp_item_id', $ppmpItemId)
            ->whereIn('purchase_requests.status', ['Confirmed', 'Completed']);

        if ($excludeRequestId) {
            $query->where('purchase_requests.id', '!=', $excludeRequestId);
        }

        $used = $query->selectRaw('COALESCE(SUM(purchase_request_items.quantity), 0) as total_quantity, COALESCE(SUM(purchase_request_items.estimated_budget), 0) as total_budget')
            ->first();

        $usedQuantity = (int) ($used->total_quantity ?? 0);
        $usedBudget = (float) ($used->total_budget ?? 0);

        return [
            'used_quantity' => $usedQuantity,
            'used_budget' => $usedBudget,
            'remaining_quantity' => max(0, (int) $ppmpItem->quantity - $usedQuantity),
            'remaining_budget' => max(0, (float) $ppmpItem->estimated_budget - $usedBudget),
        ];
    }

    private function ensureEditableRequest(string $status): void
    {
        if (!in_array($status, ['Draft', 'Disapproved'], true)) {
            abort(403);
        }
    }

    private function ppmpItemLabel($item): string
    {
        return $item->item_name ?: $item->description ?: ('Item #' . $item->id);
    }

    private function formattedPurchaseRequestNumber(PurchaseRequest $purchaseRequest): string
    {
        $date = $purchaseRequest->submitted_at ?: $purchaseRequest->created_at ?: now();
        $documentDate = $date instanceof Carbon ? $date : Carbon::parse($date);

        return $documentDate->format('Y-m-d') . '-' . str_pad((string) $purchaseRequest->id, 3, '0', STR_PAD_LEFT);
    }

    private function notifyReviewers(PurchaseRequest $purchaseRequest, string $title, string $message): void
    {
        $recipients = User::query()
            ->where('role', 'admin')
            ->where('status', 'active')
            ->get();

        foreach ($recipients as $recipient) {
            Notification::create([
                'user_id' => $recipient->id,
                'type' => 'purchase_request_submission',
                'reference_id' => $purchaseRequest->id,
                'status' => $purchaseRequest->status,
                'title' => $title,
                'message' => $message,
                'is_read' => false,
            ]);

            if (!empty($recipient->email)) {
                try {
                    Mail::raw($message, function ($mail) use ($recipient, $title) {
                        $mail->to($recipient->email)
                            ->subject('ConsoliData - ' . $title);
                    });
                } catch (\Throwable $exception) {
                    // In-app notification remains the primary channel.
                }
            }
        }
    }

    private function notifyBacUsers(PurchaseRequest $purchaseRequest, string $title, string $message): void
    {
        $recipients = User::query()
            ->where('role', 'bac')
            ->where('status', 'active')
            ->get();

        foreach ($recipients as $recipient) {
            Notification::create([
                'user_id' => $recipient->id,
                'type' => 'purchase_request_confirmation',
                'reference_id' => $purchaseRequest->id,
                'status' => $purchaseRequest->status,
                'title' => $title,
                'message' => $message,
                'is_read' => false,
            ]);

            if (!empty($recipient->email)) {
                try {
                    Mail::raw($message, function ($mail) use ($recipient, $title) {
                        $mail->to($recipient->email)
                            ->subject('ConsoliData - ' . $title);
                    });
                } catch (\Throwable $exception) {
                    // In-app notification remains the primary channel.
                }
            }
        }
    }
}
