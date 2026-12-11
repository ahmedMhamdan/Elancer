import '@/../css/elancer-locale.css';
import { createInertiaApp, router } from '@inertiajs/react';
import { Toaster } from '@/components/ui/sonner';
import { TooltipProvider } from '@/components/ui/tooltip';
import { initializeTheme } from '@/hooks/use-appearance';
import AppLayout from '@/layouts/app-layout';
import AuthLayout from '@/layouts/auth-layout';
import SettingsLayout from '@/layouts/settings/layout';
import { initializePageLoading } from '@/page-loading';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    layout: (name) => {
        switch (true) {
            case name.startsWith('learn/'):
            case name.startsWith('help/'):
            case name.startsWith('discovery/'):
            case name.startsWith('projects/'):
            case name.startsWith('proposals/'):
            case name.startsWith('invitations'):
            case name.startsWith('messages/'):
            case name.startsWith('offers/'):
            case name.startsWith('contracts/'):
            case name.startsWith('finance/'):
            case name.startsWith('payments/'):
            case name.startsWith('portfolio/'):
            case name.startsWith('saved/'):
            case name.startsWith('oauth/'):
            case name === 'onboarding':
            case name === 'welcome':
            case name === 'auth/register':
            case name === 'auth/login':
            case name === 'auth/verify-email':
            case name === 'auth/confirm-password':
            case name === 'auth/two-factor-challenge':
                return null;
            case name.startsWith('auth/'):
                return AuthLayout;
            case name.startsWith('settings/'):
                return [AppLayout, SettingsLayout];
            default:
                return AppLayout;
        }
    },
    strictMode: true,
    withApp(app) {
        return (
            <TooltipProvider delayDuration={0}>
                {app}
                <Toaster />
            </TooltipProvider>
        );
    },
    progress: { color: '#315c3d', delay: 1000 },
});

// Keep document language/direction synchronized after Inertia visits as well as reloads.
const syncDocumentLocale = (locale: unknown) => {
    document.documentElement.lang = locale === 'ar' ? 'ar' : 'en';
    document.documentElement.dir = locale === 'ar' ? 'rtl' : 'ltr';
};
router.on('navigate', (event) =>
    syncDocumentLocale(event.detail.page.props.locale),
);
router.on('success', (event) =>
    syncDocumentLocale(event.detail.page.props.locale),
);

// Local prop replacements emit clientVisit rather than a server success event.
router.on('clientVisit', (event) =>
    syncDocumentLocale(event.detail.page.props.locale),
);

// This will set light / dark mode on load...
initializeTheme();
initializePageLoading();
