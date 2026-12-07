{{-- Avatar dropdown, mirrors the user DropdownMenu in Header.tsx. Desktop only. --}}
<div class="site-topbar-user" x-data="{ open: false }" x-on:click.outside="open = false" x-on:keydown.escape.window="open = false">
    <button type="button" class="site-topbar-avatar" x-on:click="open = ! open" aria-haspopup="menu" x-bind:aria-expanded="open" aria-label="{{ $user?->display_name }}">
        <span class="site-topbar-avatar-circle">
            @if ($user?->avatar)
                <img src="{{ $user->avatar }}" alt="{{ $user->display_name }}">
            @else
                <span class="site-topbar-avatar-fallback">{{ $initials }}</span>
            @endif
        </span>
    </button>

    <div class="site-topbar-menu" x-show="open" x-cloak x-transition.opacity.duration.100ms role="menu">
        <div class="site-topbar-menu-label">
            <span class="site-topbar-menu-name">{{ $user?->display_name }}</span>
            <span class="site-topbar-menu-email">{{ $user?->email }}</span>
        </div>
        <div class="site-topbar-menu-separator"></div>

        <a href="/settings/profile" class="site-topbar-menu-item" role="menuitem">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
            {{ __('ui.nav.settings') }}
        </a>
        <div class="site-topbar-menu-separator"></div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="site-topbar-menu-item is-destructive" role="menuitem">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                {{ __('ui.nav.log_out') }}
            </button>
        </form>
    </div>
</div>
