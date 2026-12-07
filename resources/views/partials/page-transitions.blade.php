{{-- Page-switch animation, shared by the public site and the admin panel. --}}
<style>
    @media (prefers-reduced-motion: no-preference) {
        @view-transition {
            navigation: auto;
        }

        ::view-transition-old(root) {
            animation: page-out 150ms ease-in both;
        }

        ::view-transition-new(root) {
            animation: page-in 300ms cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        html.page-enter body {
            animation: page-in 300ms cubic-bezier(0.22, 1, 0.36, 1);
        }

        @keyframes page-out {
            to { opacity: 0; }
        }

        @keyframes page-in {
            from { opacity: 0; transform: translateY(12px); }
        }
    }
</style>
{{-- Inline and in <head>: `pagereveal` fires before deferred bundles run. --}}
<script>
    // Decided by destination: no animation to home (incl. #contact), gallery, or pages under /admin.
    window.animatesTo = (path) => {
        const page = path.replace(/\/+$/, '') || '/';

        return !matchMedia('(prefers-reduced-motion: reduce)').matches
            && page !== '/'
            && !/^\/(gallery|contact|admin\/)/.test(page);
    };

    // Full page loads (to and from the admin panel).
    addEventListener('pagereveal', (event) => {
        if (!window.animatesTo(location.pathname)) {
            // Skipping rejects `ready`; unhandled, it logs an AbortError.
            event.viewTransition?.ready.catch(() => {});
            event.viewTransition?.skipTransition();
        }
    });

    // /admin must animate however it is reached. Without a view transition (typed
    // address, reload, unsupporting browser) the new page animates in by itself.
    if (location.pathname.replace(/\/+$/, '') === '/admin') {
        const enter = () => document.documentElement.classList.add('page-enter');

        if ('onpagereveal' in window) {
            addEventListener('pagereveal', (event) => event.viewTransition || enter(), { once: true });
        } else {
            enter();
        }
    }
</script>
