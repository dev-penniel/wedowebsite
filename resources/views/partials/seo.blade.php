@php
    $seo = $seo ?? new \App\Support\Seo\SeoData();
    $siteName = setting('site.name');
    $ogImage = $seo->ogImage ? media_url($seo->ogImage) : null;
@endphp

<title>{{ $seo->title }}</title>
<meta name="description" content="{{ $seo->description }}" />
<link rel="canonical" href="{{ $seo->canonical }}" />
<meta name="robots" content="{{ $seo->robots }}" />
<meta name="theme-color" content="#1A355D" />
<meta name="color-scheme" content="light" />

<meta property="og:site_name" content="{{ $siteName }}" />
<meta property="og:locale" content="en_ZA" />
<meta property="og:type" content="{{ $seo->ogType }}" />
<meta property="og:title" content="{{ $seo->ogTitle ?: $seo->title }}" />
<meta property="og:description" content="{{ $seo->ogDescription ?: $seo->description }}" />
<meta property="og:url" content="{{ $seo->canonical }}" />
@if ($ogImage)
    <meta property="og:image" content="{{ $ogImage }}" />
    <meta property="og:image:alt" content="{{ $seo->imageAlt ?: $siteName }}" />
@endif
@if ($seo->publishedAt)
    <meta property="article:published_time" content="{{ $seo->publishedAt }}" />
@endif
@if ($seo->modifiedAt)
    <meta property="article:modified_time" content="{{ $seo->modifiedAt }}" />
@endif

<meta name="twitter:card" content="{{ $ogImage ? 'summary_large_image' : 'summary' }}" />
<meta name="twitter:title" content="{{ $seo->ogTitle ?: $seo->title }}" />
<meta name="twitter:description" content="{{ $seo->ogDescription ?: $seo->description }}" />
@if ($ogImage)
    <meta name="twitter:image" content="{{ $ogImage }}" />
@endif
@if (setting('seo.twitter_handle'))
    <meta name="twitter:site" content="{{ setting('seo.twitter_handle') }}" />
@endif

@if (setting('seo.google_verification'))
    <meta name="google-site-verification" content="{{ setting('seo.google_verification') }}" />
@endif

<link rel="icon" type="image/svg+xml" href="{{ media_url(setting('site.favicon')) }}" />
<link rel="apple-touch-icon" href="{{ media_url(setting('site.favicon')) }}" />

@if (! empty($seo->schema))
    <script type="application/ld+json">{!! str_replace('</', '<\/', $seo->schemaJson()) !!}</script>
@endif

{{-- chatgpt --}}
<script>!function(w,d,s,u){if(w.oaiq)return;var q=function(){q.q.push(arguments)};q.q=[];w.oaiq=q;var j=d.createElement(s);j.async=1;j.src=u;var f=d.getElementsByTagName(s)[0];f.parentNode.insertBefore(j,f);}(window,document,"script","https://bzrcdn.openai.com/sdk/oaiq.min.js");oaiq("init",{pixelId:"U8pfdT8PfffqH3xA5hfycu",debug:true});</script>

<script>!function(w,d,s,u){if(w.oaiq)return;var q=function(){q.q.push(arguments)};q.q=[];w.oaiq=q;var j=d.createElement(s);j.async=1;j.src=u;var f=d.getElementsByTagName(s)[0];f.parentNode.insertBefore(j,f);}(window,document,"script","https://bzrcdn.openai.com/sdk/oaiq.min.js");oaiq("init",{pixelId:"U8pfdT8PfffqH3xA5hfycu",debug:true});</script>
