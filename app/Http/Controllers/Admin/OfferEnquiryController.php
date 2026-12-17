<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\OfferEnquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OfferEnquiryController extends Controller
{
    public function index(Request $request): View
    {
        $enquiries = OfferEnquiry::query()
            ->with('offer')
            ->when($request->query('offer'), fn ($query, $offerId) => $query->where('offer_id', $offerId))
            ->when($request->query('status'), fn ($query, $status) => $query->where('status', $status))
            ->when($request->query('from'), fn ($query, $from) => $query->whereDate('created_at', '>=', $from))
            ->when($request->query('to'), fn ($query, $to) => $query->whereDate('created_at', '<=', $to))
            ->when($request->query('q'), function ($query, $term) {
                $query->where(function ($q) use ($term) {
                    $like = '%'.$term.'%';
                    $q->where('first_name', 'like', $like)
                        ->orWhere('last_name', 'like', $like)
                        ->orWhere('email', 'like', $like)
                        ->orWhere('phone', 'like', $like)
                        ->orWhere('message', 'like', $like)
                        ->orWhereHas('offer', fn ($offerQuery) => $offerQuery->where('title', 'like', $like));
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.offer-enquiries.index', [
            'enquiries' => $enquiries,
            'offers' => Offer::query()->orderBy('title')->get(['id', 'title', 'slug']),
            'statuses' => OfferEnquiry::STATUSES,
        ]);
    }

    public function show(OfferEnquiry $offerEnquiry): View
    {
        $offerEnquiry->load('offer');
        $offerEnquiry->markAsRead();

        return view('admin.offer-enquiries.show', [
            'enquiry' => $offerEnquiry,
            'statuses' => OfferEnquiry::STATUSES,
        ]);
    }

    public function update(Request $request, OfferEnquiry $offerEnquiry): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(OfferEnquiry::STATUSES))],
            'admin_notes' => ['nullable', 'string', 'max:10000'],
        ]);

        $offerEnquiry->update($data);

        return back()->with('status', 'Offer enquiry updated.');
    }

    public function destroy(OfferEnquiry $offerEnquiry): RedirectResponse
    {
        $offerEnquiry->delete();

        return redirect()->route('admin.offer-enquiries.index')->with('status', 'Offer enquiry deleted.');
    }
}
