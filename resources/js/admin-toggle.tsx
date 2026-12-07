import { useEffect, useState } from 'react';
import { createRoot } from 'react-dom/client';
import Switch from '@/components/ui/sky-toggle';

/** The site's theme toggle, mounted inside Filament's top bar. */
function AdminThemeToggle() {
    const root = document.documentElement;
    const [dark, setDark] = useState(root.classList.contains('dark'));

    // Filament toggles the `dark` class on <html>; follow it.
    useEffect(() => {
        const observer = new MutationObserver(() =>
            setDark(root.classList.contains('dark')),
        );
        observer.observe(root, {
            attributes: true,
            attributeFilter: ['class'],
        });

        return () => observer.disconnect();
    }, [root]);

    return (
        <div style={{ ['--sky-toggle-size' as string]: '11px' }}>
            <Switch
                checked={dark}
                onChange={() =>
                    window.dispatchEvent(
                        new CustomEvent('theme-changed', {
                            detail: dark ? 'light' : 'dark',
                        }),
                    )
                }
                aria-label="Toggle theme"
            />
        </div>
    );
}

// One in the desktop bar, one in the mobile sidebar.
document
    .querySelectorAll('.site-topbar-toggle')
    .forEach((target) => createRoot(target).render(<AdminThemeToggle />));
