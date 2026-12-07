{{-- The public site's mobile sidebar (Header.tsx) for the admin panel. Filament's own sidebar stays on the left. --}}
{{-- A modal <dialog> gives focus trapping and Escape, and sits above Filament's sidebar. Close it at lg, where it is not rendered but would still block the page. --}}
<div x-data x-on:resize.window="window.innerWidth >= 1024 && $refs.drawer.close()">
    <button type="button" class="site-sidebar-trigger" x-on:click="$refs.drawer.showModal()" aria-haspopup="dialog" aria-label="{{ __('ui.nav.navigation_menu') }}">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>

    <dialog x-ref="drawer" class="site-sidebar" aria-label="{{ __('ui.nav.navigation_menu') }}" x-on:click="$event.target === $el && $el.close()">
        <nav class="site-sidebar-panel" aria-label="{{ __('ui.nav.main') }}">
            <button type="button" class="site-sidebar-close" x-on:click="$refs.drawer.close()" aria-label="{{ __('ui.common.close') }}">&times;</button>

            <details class="site-sidebar-user">
                <summary class="site-sidebar-link">
                    <span class="site-topbar-avatar-circle">
                        @if ($user?->avatar)
                            <img src="{{ $user->avatar }}" alt="">
                        @else
                            <span class="site-topbar-avatar-fallback">{{ $initials }}</span>
                        @endif
                    </span>
                    {{ $user?->display_name }}
                </summary>
                <a href="/settings/profile" class="site-sidebar-link">{{ __('ui.nav.settings') }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="site-sidebar-link is-destructive">{{ __('ui.nav.log_out') }}</button>
                </form>
            </details>

            <div class="site-sidebar-controls">
                @include('filament.site-topbar-lang')
                <div class="site-topbar-toggle" wire:ignore></div>
            </div>

            <a href="/" class="site-sidebar-link">{{ __('ui.nav.home') }}</a>
            <a href="/gallery" class="site-sidebar-link">{{ __('ui.nav.gallery') }}</a>
            <a href="/#contact" class="site-sidebar-link">{{ __('ui.nav.contact') }}</a>
            <a href="/admin" class="site-sidebar-link is-active" aria-current="page">{{ __('ui.nav.admin') }}</a>
        </nav>
    </dialog>
</div>
