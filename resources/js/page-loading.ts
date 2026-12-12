import { router } from '@inertiajs/react';

export function initializePageLoading() {
    const skeleton = document.getElementById('page-skeleton');
    if (!skeleton) return;

    let activeVisit: object | undefined;
    let content: HTMLElement | null = null;
    let wasInert = false;

    function clear() {
        skeleton?.removeAttribute('data-loading');
        if (content) content.inert = wasInert;
        activeVisit = undefined;
        content = null;
    }

    router.on('start', ({ detail: { visit } }) => {
        if (
            visit.method !== 'get' ||
            visit.async ||
            visit.prefetch ||
            !visit.showProgress ||
            visit.only.length ||
            visit.except.length
        )
            return;

        clear();
        activeVisit = visit;
        content = document.getElementById('app');
        if (!content) return;
        wasInert = content.inert;
        content.inert = true;
        skeleton.dispatchEvent(
            new CustomEvent('destination', { detail: visit.url.pathname }),
        );
        skeleton.setAttribute(
            'aria-label',
            document.documentElement.lang === 'ar'
                ? 'جارٍ تحميل الصفحة'
                : 'Loading page',
        );
        skeleton.setAttribute('data-loading', '');
    });

    router.on('finish', ({ detail: { visit } }) => {
        if (visit === activeVisit) clear();
    });
    window.addEventListener('pageshow', clear);
}
