<div class="lang-switcher" role="group">
    <svg class="lang-switcher-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 8 6 6"/><path d="m4 14 6-6 2-3"/><path d="M2 5h12"/><path d="M7 2h1"/><path d="m22 22-5-10-5 10"/><path d="M14 18h6"/></svg>
    @foreach (config('app.available_locales') as $code => $label)
        <form method="POST" action="/locale/{{ $code }}">
            @csrf
            <button type="submit" title="{{ $label }}" aria-label="{{ $label }}" aria-pressed="{{ app()->getLocale() === $code ? 'true' : 'false' }}" @class(['is-active' => app()->getLocale() === $code])>
                {{ $code === 'uk' ? 'UA' : strtoupper($code) }}
            </button>
        </form>
    @endforeach
</div>
