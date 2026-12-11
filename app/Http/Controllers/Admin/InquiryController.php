<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function index(Request $request): View
    {
        $inquiries = Inquiry::query()
            ->when($request->query('type'), fn ($query, $type) => $query->where('type', $type))
            ->when($request->query('status'), fn ($query, $status) => $query->where('status', $status))
            ->when($request->query('q'), function ($query, $term) {
                $query->where(function ($q) use ($term) {
                    $like = '%'.$term.'%';
                    $q->where('first_name', 'like', $like)
                        ->orWhere('last_name', 'like', $like)
                        ->orWhere('email', 'like', $like)
                        ->orWhere('company', 'like', $like);
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.inquiries.index', [
            'inquiries' => $inquiries,
            'types' => [
                Inquiry::TYPE_AUDIT => 'Growth audit',
                Inquiry::TYPE_HOSTING => 'Hosting',
                Inquiry::TYPE_AI => 'AI verification',
                Inquiry::TYPE_CONTACT => 'Contact',
            ],
            'statuses' => [
                Inquiry::STATUS_NEW => 'New',
                Inquiry::STATUS_READ => 'Read',
                Inquiry::STATUS_REPLIED => 'Replied',
                Inquiry::STATUS_ARCHIVED => 'Archived',
            ],
        ]);
    }

    public function show(Inquiry $inquiry): View
    {
        $inquiry->markAsRead();

        return view('admin.inquiries.show', ['inquiry' => $inquiry]);
    }

    public function update(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in([Inquiry::STATUS_NEW, Inquiry::STATUS_READ, Inquiry::STATUS_REPLIED, Inquiry::STATUS_ARCHIVED])],
            'admin_notes' => ['nullable', 'string', 'max:10000'],
        ]);

        if ($data['status'] === Inquiry::STATUS_REPLIED && ! $inquiry->replied_at) {
            $data['replied_at'] = now();
        }

        $inquiry->update($data);

        return back()->with('status', 'Enquiry updated.');
    }

    public function destroy(Inquiry $inquiry): RedirectResponse
    {
        $inquiry->delete();

        return redirect()->route('admin.inquiries.index')->with('status', 'Enquiry deleted.');
    }
}
