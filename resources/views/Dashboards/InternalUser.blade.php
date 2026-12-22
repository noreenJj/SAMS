{{-- Fallback InternalUser --}}
<div style="padding: 15px;">
    <h3>{{ __('dashboard.internal_welcome', ['name' => auth()->user()->first_name ?? auth()->user()->email]) }}!</h3>
    <p>Admin dashboard — fallback version. Tumia /dashboard kwa main dashboard.</p>
</div>