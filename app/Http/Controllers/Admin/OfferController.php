<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\OfferCategory;
use App\Services\MediaService;
use App\Services\PostContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OfferController extends Controller
{
    public function index(Request $request): View
    {
        $offers = Offer::query()
            ->with('category')
            ->withCount('enquiries')
            ->when($request->query('q'), fn ($query, $term) => $query->search($term))
            ->when($request->query('status'), fn ($query, $state) => $query->inState($state))
            ->when($request->query('category'), fn ($query, $category) => $query->where('offer_category_id', $category))
            ->latest('updated_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.offers.index', [
            'offers' => $offers,
            'categories' => OfferCategory::orderBy('name')->get(),
            'states' => Offer::STATES,
        ]);
    }

    public function create(): View
    {
        return view('admin.offers.form', [
            'offer' => new Offer([
                'is_published' => false,
                'starts_at' => now()->startOfHour(),
                'expires_at' => null,
            ]),
            'categories' => OfferCategory::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, MediaService $media): RedirectResponse
    {
        $data = $this->validated($request, $media, null);

        $offer = Offer::create($data);

        return redirect()
            ->route('admin.offers.edit', $offer)
            ->with('status', 'Offer saved.');
    }

    public function edit(Offer $offer): View
    {
        $offer->loadCount('enquiries');

        return view('admin.offers.form', [
            'offer' => $offer,
            'categories' => OfferCategory::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Offer $offer, MediaService $media): RedirectResponse
    {
        $data = $this->validated($request, $media, $offer);

        $offer->update($data);

        return redirect()
            ->route('admin.offers.edit', $offer)
            ->with('status', 'Offer updated.');
    }

    public function destroy(Offer $offer): RedirectResponse
    {
        if ($offer->enquiries()->exists()) {
            return back()->with('error', 'This offer has enquiries and cannot be deleted. Unpublish it instead to preserve its enquiry history.');
        }

        $offer->delete();

        return redirect()->route('admin.offers.index')->with('status', 'Offer deleted.');
    }

    public function toggle(Offer $offer): RedirectResponse
    {
        if ($offer->is_published) {
            $offer->update(['is_published' => false]);

            return back()->with('status', 'Offer unpublished.');
        }

        $offer->update([
            'is_published' => true,
            'published_at' => $offer->published_at ?? now(),
        ]);

        $state = $offer->fresh()->state();

        $message = match ($state) {
            Offer::STATE_SCHEDULED => 'Offer published. It is scheduled to go live on its start date.',
            Offer::STATE_EXPIRED => 'Offer published, but its expiry date has already passed.',
            default => 'Offer published and live.',
        };

        return back()->with('status', $message);
    }

    protected function validated(Request $request, MediaService $media, ?Offer $offer): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:190'],
            'slug' => ['nullable', 'string', 'max:190'],
            'offer_category_id' => ['nullable', 'exists:offer_categories,id'],
            'short_description' => ['nullable', 'string', 'max:600'],
            'body' => ['required', 'string'],
            'terms_conditions' => ['nullable', 'string', 'max:20000'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date'],
            'is_published' => ['boolean'],
            'featured_image' => ['nullable', 'string', 'max:2048'],
            'featured_image_alt' => ['nullable', 'string', 'max:190'],
            'banner_image' => ['nullable', 'string', 'max:2048'],
            'banner_image_alt' => ['nullable', 'string', 'max:190'],
            'supporting_image' => ['nullable', 'string', 'max:2048'],
            'supporting_image_alt' => ['nullable', 'string', 'max:190'],
            'promo_banner_enabled' => ['boolean'],
            'promo_banner_desktop' => ['nullable', 'string', 'max:2048'],
            'promo_banner_desktop_alt' => ['nullable', 'string', 'max:190'],
            'promo_banner_mobile' => ['nullable', 'string', 'max:2048'],
            'promo_banner_mobile_alt' => ['nullable', 'string', 'max:190'],
            'featured_upload' => ['nullable', 'image', 'max:5120'],
            'banner_upload' => ['nullable', 'image', 'max:5120'],
            'supporting_upload' => ['nullable', 'image', 'max:5120'],
            'promo_banner_desktop_upload' => ['nullable', 'image', 'max:5120'],
            'promo_banner_mobile_upload' => ['nullable', 'image', 'max:5120'],
            'remove_promo_banner_desktop' => ['nullable', 'boolean'],
            'remove_promo_banner_mobile' => ['nullable', 'boolean'],
            'meta_title' => ['nullable', 'string', 'max:190'],
            'meta_description' => ['nullable', 'string', 'max:300'],
        ];

        if (filled($request->input('starts_at'))) {
            $rules['expires_at'][] = 'after_or_equal:starts_at';
        }

        $data = $request->validate($rules);

        unset(
            $data['featured_upload'],
            $data['banner_upload'],
            $data['supporting_upload'],
            $data['promo_banner_desktop_upload'],
            $data['promo_banner_mobile_upload'],
            $data['remove_promo_banner_desktop'],
            $data['remove_promo_banner_mobile'],
        );

        $data['body'] = PostContent::forStorage($data['body']);

        if (! PostContent::hasContent($data['body'])) {
            throw ValidationException::withMessages([
                'body' => 'Write some content for the offer description.',
            ]);
        }

        $data['terms_conditions'] = filled($data['terms_conditions'] ?? null)
            ? PostContent::forStorage($data['terms_conditions'])
            : null;

        $data['slug'] = Offer::uniqueSlug(($data['slug'] ?? null) ?: ($offer?->slug ?: $data['title']), $offer?->id);
        $data['is_published'] = $request->boolean('is_published');
        $data['promo_banner_enabled'] = $request->has('promo_banner_enabled')
            ? $request->boolean('promo_banner_enabled')
            : (bool) ($offer?->promo_banner_enabled ?? false);

        if ($data['is_published']) {
            $data['published_at'] = $offer?->published_at ?? now();
        } else {
            unset($data['published_at']);
        }

        $data['featured_image'] = $this->image($request, 'featured_upload', $media, $data['featured_image'] ?? $offer?->featured_image);
        $data['banner_image'] = $this->image($request, 'banner_upload', $media, $data['banner_image'] ?? $offer?->banner_image);
        $data['supporting_image'] = $this->image($request, 'supporting_upload', $media, $data['supporting_image'] ?? $offer?->supporting_image);

        $data['promo_banner_desktop'] = $this->image(
            $request,
            'promo_banner_desktop_upload',
            $media,
            $data['promo_banner_desktop'] ?? $offer?->promo_banner_desktop,
            $request->boolean('remove_promo_banner_desktop')
        );
        $data['promo_banner_mobile'] = $this->image(
            $request,
            'promo_banner_mobile_upload',
            $media,
            $data['promo_banner_mobile'] ?? $offer?->promo_banner_mobile,
            $request->boolean('remove_promo_banner_mobile')
        );

        return $data;
    }

    protected function image(Request $request, string $field, MediaService $media, ?string $current, bool $remove = false): ?string
    {
        if ($request->hasFile($field)) {
            return $media->store($request->file($field), $request->user()->id)->path;
        }

        if ($remove) {
            return null;
        }

        return filled($current) ? $current : null;
    }
}
