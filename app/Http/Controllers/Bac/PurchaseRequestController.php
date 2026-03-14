<?php

namespace App\Http\Controllers\Bac;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class PurchaseRequestController extends Controller
{
    public function index()
    {
        $purchaseRequests = $this->baseQuery()
            ->orderByDesc('purchase_requests.id')
            ->get();

        return view('bac.requests.index', compact('purchaseRequests'));
    }

    public function show($id)
    {
        $purchaseRequest = $this->baseQuery()
            ->where('purchase_requests.id', $id)
            ->firstOrFail();

        $items = PurchaseRequestItem::query()
            ->leftJoin('categories', 'purchase_request_items.category_id', '=', 'categories.id')
            ->select('purchase_request_items.*', 'categories.name as category_name')
            ->where('purchase_request_id', $purchaseRequest->id)
            ->orderBy('purchase_request_items.id')
            ->get();

        return view('bac.requests.show', compact('purchaseRequest', 'items'));
    }

    public function print($id)
    {
        $purchaseRequest = $this->baseQuery()
            ->where('purchase_requests.id', $id)
            ->firstOrFail();

        $items = PurchaseRequestItem::query()
            ->leftJoin('categories', 'purchase_request_items.category_id', '=', 'categories.id')
            ->select('purchase_request_items.*', 'categories.name as category_name')
            ->where('purchase_request_id', $purchaseRequest->id)
            ->orderBy('purchase_request_items.id')
            ->get();

        $reviewer = $purchaseRequest->reviewed_by ? User::find($purchaseRequest->reviewed_by) : null;
        $isApprovedState = in_array($purchaseRequest->status, ['Approved', 'Confirmed', 'Completed'], true);

        return view('prints.purchase-request', [
            'purchaseRequest' => $purchaseRequest,
            'items' => $items,
            'departmentName' => $purchaseRequest->department_name,
            'fundSourceName' => $purchaseRequest->fund_source_name,
            'requesterName' => $purchaseRequest->user_name ?? 'Unknown User',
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

    public function uploadNotice(Request $request, $id)
    {
        $request->validate([
            'notice_type' => 'required|in:award,failure',
            'notice_file' => 'required|file|mimes:pdf,doc,docx,png,jpg,jpeg|max:5120',
        ]);

        $purchaseRequest = PurchaseRequest::findOrFail($id);

        if (!in_array($purchaseRequest->status, ['Confirmed', 'Completed'], true)) {
            return back()->withErrors([
                'error' => 'BAC can upload notices only after the unit confirms the approved purchase request.',
            ]);
        }

        if ($request->notice_type === 'award') {
            if (!in_array($purchaseRequest->status, ['Confirmed', 'Completed'], true)) {
                return back()->withErrors([
                    'error' => 'Award notices can only be uploaded for confirmed or completed purchase requests.',
                ]);
            }

            if ($purchaseRequest->award_notice_path) {
                return back()->withErrors([
                    'error' => 'An award notice was already uploaded for this purchase request.',
                ]);
            }

            if ($purchaseRequest->failure_notice_path) {
                return back()->withErrors([
                    'error' => 'A failure notice already exists for this purchase request, so an award notice cannot be uploaded.',
                ]);
            }
        }

        if ($request->notice_type === 'failure') {
            if ($purchaseRequest->status !== 'Confirmed') {
                return back()->withErrors([
                    'error' => 'Failure notices can only be uploaded while the purchase request is still in confirmed status.',
                ]);
            }

            if ($purchaseRequest->failure_notice_path || $purchaseRequest->award_notice_path) {
                return back()->withErrors([
                    'error' => 'A final BAC notice already exists for this purchase request.',
                ]);
            }
        }

        $path = $request->file('notice_file')->store('bac-notices', 'public');

        if ($request->notice_type === 'award') {
            $purchaseRequest->update([
                'award_notice_path' => $path,
                'status' => 'Completed',
            ]);

            $message = 'An award notice was uploaded for purchase request #' . $purchaseRequest->id . '.';
        } else {
            $purchaseRequest->update([
                'failure_notice_path' => $path,
                'status' => 'Disapproved',
            ]);

            $message = 'A failure notice was uploaded for purchase request #' . $purchaseRequest->id . '.';
        }

        $owner = User::find($purchaseRequest->user_id);
        if ($owner) {
            Notification::create([
                'user_id' => $owner->id,
                'type' => 'purchase_request_notice',
                'reference_id' => $purchaseRequest->id,
                'status' => $purchaseRequest->status,
                'title' => 'BAC Notice Uploaded',
                'message' => $message,
                'is_read' => false,
            ]);

            if (!empty($owner->email)) {
                try {
                    Mail::raw($message, function ($mail) use ($owner) {
                        $mail->to($owner->email)
                            ->subject('ConsoliData BAC Notice Update');
                    });
                } catch (\Throwable $exception) {
                    // Keep uploaded notice even when email sending is unavailable.
                }
            }
        }

        return back()->with('success', 'Notice uploaded successfully.');
    }

    public function profile()
    {
        return view('bac.profile');
    }

    private function baseQuery()
    {
        return PurchaseRequest::query()
            ->leftJoin('users', 'purchase_requests.user_id', '=', 'users.id')
            ->leftJoin('department_units', 'purchase_requests.department_unit_id', '=', 'department_units.id')
            ->leftJoin('fund_sources', 'purchase_requests.fund_source_id', '=', 'fund_sources.id')
            ->whereIn('purchase_requests.status', ['Approved', 'Confirmed', 'Completed', 'Disapproved'])
            ->select(
                'purchase_requests.*',
                'users.name as user_name',
                'users.email as user_email',
                'department_units.name as department_name',
                'fund_sources.name as fund_source_name',
                DB::raw('(select count(*) from purchase_request_items where purchase_request_items.purchase_request_id = purchase_requests.id) as items_count'),
                DB::raw('(select coalesce(sum(purchase_request_items.estimated_budget), 0) from purchase_request_items where purchase_request_items.purchase_request_id = purchase_requests.id) as total_estimated_budget')
            );
    }

    private function formattedPurchaseRequestNumber(PurchaseRequest $purchaseRequest): string
    {
        $date = $purchaseRequest->submitted_at ?: $purchaseRequest->created_at ?: now();
        $documentDate = $date instanceof Carbon ? $date : Carbon::parse($date);

        return $documentDate->format('Y-m-d') . '-' . str_pad((string) $purchaseRequest->id, 3, '0', STR_PAD_LEFT);
    }
}
