@component('mail::message')
# New {{ $inquiry->typeLabel() }}

A new enquiry was submitted through the {{ setting('site.name') }} website.

**Name:** {{ $inquiry->name() }}
**Email:** {{ $inquiry->email }}
@if ($inquiry->phone)
**Phone:** {{ $inquiry->phone }}
@endif
@if ($inquiry->company)
**Company:** {{ $inquiry->company }}
@endif
@if ($inquiry->website)
**Website:** {{ $inquiry->website }}
@endif

**Submitted:** {{ $inquiry->created_at?->format('j F Y, H:i') }}
**Source:** {{ $inquiry->source ?: 'Website' }}
@if ($inquiry->page_url)
**Page:** {{ $inquiry->page_url }}
@endif

@if (! empty($details))
@component('mail::table')
| Detail | Value |
| :----- | :---- |
@foreach ($details as $key => $value)
| {{ ucfirst(str_replace('_', ' ', $key)) }} | {{ is_array($value) ? implode(', ', $value) : $value }} |
@endforeach
@endcomponent
@endif

@if ($inquiry->message)
**Message**

{{ $inquiry->message }}
@endif

@component('mail::button', ['url' => route('admin.inquiries.show', $inquiry)])
View in dashboard
@endcomponent

Thanks,<br>
{{ setting('site.name') }}
@endcomponent
