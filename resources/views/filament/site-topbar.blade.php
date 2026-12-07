@php
    use Filament\Support\Icons\Heroicon;
    use Filament\View\PanelsIconAlias;
    use Illuminate\Support\Str;

    $user = auth()->user();
    $initials = Str::of((string) $user?->display_name)->explode(' ')->map(fn ($word) => Str::substr($word, 0, 1))->take(2)->implode('');
@endphp

{{-- Mirrors resources/js/components/Header.tsx (desktop + mobile). Keep class values in sync with it. --}}
<div x-data="filamentSidebarBackground" x-bind:inert="$store.sidebar.isOpenMobile && ! hasOpenModal" class="fi-topbar-ctn">
    <nav aria-label="{{ __('ui.nav.main') }}" class="fi-topbar site-topbar">
        {{-- Mobile header --}}
        <div class="site-topbar-mobile">
            <div class="site-topbar-mobile-start">
                <x-filament::icon-button
                    color="gray"
                    :icon="Heroicon::OutlinedBars3"
                    :icon-alias="PanelsIconAlias::TOPBAR_OPEN_SIDEBAR_BUTTON"
                    icon-size="lg"
                    :label="__('filament-panels::layout.actions.sidebar.expand.label')"
                    x-cloak
                    x-data="{}"
                    aria-controls="fi-main-sidebar"
                    x-bind:aria-expanded="$store.sidebar.isOpen"
                    x-on:click="$store.sidebar.open($event.currentTarget)"
                    x-show="! $store.sidebar.isOpen"
                    class="fi-topbar-open-sidebar-btn"
                />
                <x-filament::icon-button
                    color="gray"
                    :icon="Heroicon::OutlinedXMark"
                    :icon-alias="PanelsIconAlias::TOPBAR_CLOSE_SIDEBAR_BUTTON"
                    icon-size="lg"
                    :label="__('filament-panels::layout.actions.sidebar.collapse.label')"
                    x-cloak
                    x-data="{}"
                    aria-controls="fi-main-sidebar"
                    x-bind:aria-expanded="$store.sidebar.isOpen"
                    x-on:click="$store.sidebar.close()"
                    x-show="$store.sidebar.isOpen"
                    class="fi-topbar-close-sidebar-btn"
                />
            </div>

            <a href="/" class="site-topbar-logo site-topbar-logo-mobile" aria-label="{{ __('ui.nav.home') }}">
                <img src="/nastias-gallery-logo.png" alt="" width="1067" height="772">
            </a>

            <div class="site-topbar-mobile-end">
                @include('filament.site-sidebar', ['user' => $user, 'initials' => $initials])
            </div>
        </div>

        {{-- Desktop header --}}
        <div class="site-topbar-desktop">
            <div class="site-topbar-inner">
                <a href="/" class="site-topbar-logo" aria-label="{{ __('ui.nav.home') }}">
                    <img src="/nastias-gallery-logo.png" alt="" width="1067" height="772">
                </a>

                <div class="site-topbar-nav">
                    <a href="/" class="site-topbar-link">{{ __('ui.nav.home') }}</a>
                    <a href="/gallery" class="site-topbar-link">{{ __('ui.nav.gallery') }}</a>
                    <a href="/#contact" class="site-topbar-link">{{ __('ui.nav.contact') }}</a>
                    <a href="/admin" class="site-topbar-link is-active" aria-current="page">{{ __('ui.nav.admin') }}</a>

                    @include('filament.site-topbar-user', ['user' => $user, 'initials' => $initials])

                    @include('filament.site-topbar-lang')

                    <div id="admin-theme-toggle" class="site-topbar-toggle" wire:ignore></div>
                </div>
            </div>
        </div>
    </nav>
</div>
