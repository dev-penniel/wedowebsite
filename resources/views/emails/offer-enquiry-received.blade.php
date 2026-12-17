@component('mail::message')
# New offer enquiry

A new enquiry was submitted for **{{ $offer?->title ?? 'an offer' }}** on the {{ setting('site.name') }} website.

@if ($offer)
**Offer:** [{{ $offer->title }}]({{ $offer->url() }})

@endif
**Name:** {{ $enquiry->name() }}
**Email:** {{ $enquiry->email }}
@if ($enquiry->phone)
**Phone:** {{ $enquiry->phone }}
@endif

**Submitted:** {{ $enquiry->created_at?->format('j F Y, H:i') }}

@if ($enquiry->message)
**Enquiry**

{{ $enquiry->message }}
@endif

@if ($offer)
@component('mail::button', ['url' => route('admin.offer-enquiries.show', $enquiry)])
View offer enquiry
@endcomponent
@endif

Thanks,<br>
{{ setting('site.name') }}
@endcomponent
