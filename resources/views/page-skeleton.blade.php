{{-- Run before the deferred application bundle so cold visits also get their own layout.
     Only static shapes enter the markup. Paths and component names are lookup keys. --}}
<script>
(() => {
    const loader = document.getElementById('page-skeleton');
    const root = loader.firstElementChild;
    const box = (kind, ...children) => '<div class="el-loading-' + kind + '">' + children.join('') + '</div>';
    const bar = (width = 100, height = 12) =>
        '<div class="el-loading-bar" style="width:' + width + '%;height:' + height + 'px"></div>';
    const stack = (...items) => box('stack', ...items);
    const card = (...items) => box('card', ...items);
    const row = (...items) => box('row', ...items);
    const grid = (count, ...items) => box('grid columns-' + count, ...items);
    const title = bar(38, 30);
    const intro = stack(title, bar(62));
    const actions = row(bar(24, 40), bar(18, 40));
    const copy = stack(bar(), bar(94), bar(71));
    const field = stack(bar(28), bar(100, 44));
    const person = row(box('avatar'), stack(bar(58, 16), bar(38)));
    const tabs = row(bar(14, 28), bar(16, 28), bar(12, 28));
    const search = row(bar(78, 48), bar(20, 48));
    const browseHeading = stack(bar(45, 44), bar(68, 18));
    const browseSearch = box('search', row(bar(82, 44), bar(16, 44)));
    const metrics = n => grid(n, card(bar(52), bar(34, 26)).repeat(n));
    const table = (...widths) => card(row(...widths.map(w => bar(w, 16))),
        box('line', row(...widths.map(w => bar(w)))).repeat(7));
    const chat = stack(search, tabs, person.repeat(7));
    const thread = stack(person, bar(52, 64), box('reply', bar(46, 82)), bar(67, 48),
        box('reply', bar(38, 62)), bar(100, 56));
    const symbol = box('symbol', bar(100, 52));
    const header = box('header', row(bar(14, 28), bar(42, 15), bar(17, 36)));
    const site = (...items) => header + box('content', ...items);
    const workspace = (...items) => box('workspace',
        box('sidebar', bar(70, 30), bar(84, 18).repeat(9)), site(...items));
    const settings = (...items) => workspace(title, box('filters', stack(bar(72, 20).repeat(6)), stack(...items)));
    const auth = (...items) => box('center', stack(intro, ...items));
    const registration = (...items) => header + box('registration',
        stack(...items), box('art', bar(100, 540)));
    const authHeading = stack(bar(66, 38), bar(50, 38), bar(92, 15), bar(62, 15));
    const providers = stack(bar(36), bar(100, 46), bar(100, 46));
    const list = (...items) => card(...items).repeat(3);
    const editor = (...items) => workspace(bar(14), title, card(...items, actions));
    const pages = new Map();
    const routes = [];
    function page(name, paths, render) {
        pages.set(name, render);
        for (const path of paths.split(' ')) {
            if (path) routes.push([new RegExp('^/' + path.replaceAll(':id', '[^/]+') + '/?$'), name]);
        }
    }

    page('welcome', '', () => site(box('hero', bar(22, 32), bar(78, 68), bar(58, 68),
        bar(56, 18), bar(44, 18), row(bar(46, 50), bar(46, 50)), bar(28))));
    page('discovery/jobs', 'jobs', () => site(row(browseHeading, bar(13, 44)), browseSearch, row(bar(20), bar(28, 40)),
        grid(2, card(symbol, row(bar(42), bar(20)), bar(80, 22), copy, tabs, actions).repeat(4))));
    page('discovery/categories', 'categories', () => site(browseHeading, browseSearch, bar(26),
        grid(2, card(symbol, box('line', row(bar(55, 20), bar(7, 18))), bar(74)).repeat(6))));
    page('discovery/freelancers', 'freelancers', () => site(intro, grid(3, field.repeat(3)), bar(20),
        grid(3, card(person, bar(48), copy, tabs, actions).repeat(6))));
    page('discovery/job', 'jobs/:id', () => site(bar(16), box('detail',
        stack(intro, tabs, copy, copy, bar(42, 20), tabs), card(bar(50, 26), field, bar(100, 44), person))));
    page('discovery/freelancer', 'freelancers/:id', () => site(bar(18), row(box('portrait'), stack(bar(24), title, bar(55), tabs)),
        actions, box('detail', stack(card(title, copy), card(title, grid(2, bar(100, 150).repeat(2)))),
            stack(card(title, tabs), card(intro, copy)))));
    page('discovery/portfolio-case', 'portfolio/:id', () => site(bar(15), intro, box('detail',
        card(copy, bar(100, 340)), card(person, bar(64), actions))));
    page('help/index', 'help', () => site(intro, search, box('filters', stack(bar(80, 22).repeat(6)),
        stack(card(bar(72, 18)).repeat(6)))));
    page('learn/show', 'learn/:id', () => site(bar(16), intro, box('filters', stack(bar(78, 18).repeat(5)),
        stack(title, copy, actions, title, copy, actions))));

    page('auth/login', 'login', () => registration(authHeading, field, field,
        row(bar(25), bar(30)), bar(100, 46), providers, bar(100, 46), bar(54)));
    page('auth/register', 'register', () => registration(authHeading, field.repeat(4),
        bar(100, 46), bar(72), providers, bar(64)));
    page('auth/social-complete', 'auth/complete', () => header + box('registration', stack(title, field, bar(100, 46))));
    page('auth/forgot-password', 'forgot-password', () => auth(field, bar(100, 44), bar(42)));
    page('auth/reset-password', 'reset-password/:id', () => auth(field.repeat(3), bar(76), bar(100, 44)));
    page('auth/confirm-password', 'user/confirm-password', () => auth(field, bar(100, 44), bar(100, 40)));
    page('auth/two-factor-challenge', 'two-factor-challenge', () => auth(grid(6, bar(100, 50).repeat(6)), bar(100, 44), bar(60)));
    page('auth/verify-email', 'email/verify', () => registration(tabs, intro, bar(64, 22), copy, bar(100, 44), bar(32)));
    page('oauth/authorize', 'oauth/authorize', () => auth(person, bar(74, 18).repeat(3), actions));
    page('oauth/expired', '', () => auth(copy, bar(62, 40)));
    page('onboarding', 'onboarding', () => site(tabs, intro, grid(2, card(box('avatar'), bar(65, 20), copy).repeat(2)), actions));
    page('dashboard', 'dashboard', () => workspace(intro, metrics(4), box('detail',
        card(title, tabs, copy, actions), card(bar(54, 18), bar(75, 16).repeat(4))),
        card(title, grid(2, stack(bar(48), bar(28, 22)).repeat(2))), grid(2, card(title, person.repeat(3)).repeat(2))));
    page('marketplace-profile', 'my-profile', () => workspace(intro, card(person, actions), card(grid(2, field.repeat(4)), bar(100, 110))));
    page('notifications/index', 'notifications', () => workspace(row(title, bar(20, 38)), tabs, card(person.repeat(6))));
    page('settings/profile', 'settings settings/profile', () => settings(field.repeat(2), actions, card(bar(42), copy, actions)));
    page('settings/appearance', 'settings/appearance', () => settings(tabs));
    page('settings/security', 'settings/security', () => settings(field.repeat(3), bar(64), actions, person));
    page('settings/notifications', 'settings/notifications', () => settings(row(bar(5, 20), stack(bar(55), bar(92))).repeat(6), actions));
    page('settings/tokens', 'settings/tokens', () => settings(copy, field, bar(52).repeat(3), actions, table(40, 20, 15)));
    page('settings/agents', 'settings/agents', () => settings(copy, list(person, tabs, actions)));

    page('messages/index', 'messages', () => workspace(box('chat', chat, box('empty', bar(36, 22), bar(54)))));
    page('messages/show', 'messages/:id', () => workspace(box('chat open', chat, thread)));
    page('projects/index', 'my-projects', () => workspace(row(title, bar(18, 44)), metrics(4), tabs, list(intro, tabs, actions)));
    page('projects/edit', 'my-projects/:id/edit', () => workspace(row(intro, bar(20, 38)), tabs, card(field, bar(100, 170), actions)));
    page('portfolio/index', 'my-portfolio', () => workspace(intro, actions, list(row(bar(20, 24), bar(15)), bar(60, 22), copy, actions)));
    page('portfolio/edit', 'my-portfolio/create my-portfolio/:id/edit', () => editor(field, bar(100, 200), field, bar(100, 120)));
    page('proposals/index', 'my-proposals', () => workspace(intro, tabs, list(row(title, bar(22)), bar(54), tabs)));
    page('proposals/edit', 'jobs/:id/apply', () => editor(intro, grid(2, field.repeat(2)), bar(100, 190), actions));
    page('proposals/show', 'proposals/:id', () => workspace(bar(17), intro, card(person, tabs, copy, copy, actions)));
    page('proposals/applicants', 'my-projects/:id/proposals', () => workspace(bar(20), intro, actions, list(person, tabs, copy, actions)));
    page('proposals/compare', 'my-projects/:id/proposals/compare', () => workspace(bar(18), intro, grid(3, card(person, tabs, copy, copy, actions).repeat(3))));
    page('offers/index', 'offers offers/:id', () => workspace(intro, metrics(4), tabs, box('chat',
        stack(card(person, bar(76), bar(42, 18)).repeat(4)), card(intro, person, metrics(3), copy, actions))));
    page('offers/create', 'proposals/:id/offer', () => editor(person, grid(3, field.repeat(3)), bar(100, 150)));
    page('contracts/index', 'contracts', () => workspace(intro, metrics(4), tabs, list(person, title, bar(100, 8), actions)));
    page('contracts/show', 'contracts/:id', () => workspace(bar(18), intro, person, tabs, card(title, copy, grid(3, field.repeat(3)), actions)));
    page('finance/index', 'finance', () => workspace(intro, metrics(3), card(person, actions), table(35, 20, 16, 12)));
    page('finance/payments', 'finance/payments', () => workspace(bar(18), intro, table(28, 18, 14, 12, 16)));
    page('payments/simulator', 'payments/:id/simulator', () => workspace(intro, card(bar(50, 32), copy, actions)));
    page('invitations/index', 'invitations invitations/:id', () => workspace(intro, tabs, list(person, bar(68, 18), actions)));
    page('invitations/create', 'freelancers/:id/invite', () => workspace(person, intro, list(bar(64, 20), bar(42), actions)));
    page('invitations/blocked', 'blocked-accounts', () => workspace(bar(19), intro, list(person, bar(22, 38))));
    page('saved/projects', 'saved/projects', () => workspace(title, tabs, list(intro, copy, actions)));
    page('saved/freelancers', 'saved/freelancers', () => workspace(title, tabs, list(person, bar(38), tabs, actions)));
    page('saved/searches', 'saved/searches', () => workspace(title, tabs, list(bar(42, 18), tabs, actions)));
    page('reports/index', 'my-reports', () => workspace(intro, table(32, 22, 16, 14)));

    page('admin/accounts/index', 'admin/accounts', () => workspace(title, search, table(30, 14, 18, 14, 10)));
    page('admin/accounts/show', 'admin/accounts/:id', () => workspace(bar(16), person, card(grid(2, field.repeat(6)), actions)));
    page('admin/administrators/index', 'admin/administrators', () => workspace(intro, search, table(32, 22, 17, 12)));
    page('admin/administrators/edit', 'admin/administrators/:id/edit', () => workspace(title, card(person, tabs, bar(100, 125), actions)));
    page('admin/categories/index', 'admin/categories', () => workspace(row(title, bar(19, 40)), tabs, table(45, 15, 12, 14)));
    page('admin/categories/form', 'admin/categories/create admin/categories/:id/edit', () => workspace(title, card(field.repeat(3), actions)));
    page('admin/categories/security', '', () => workspace(intro, actions));
    page('admin/skills/index', 'admin/skills', () => workspace(row(title, bar(16, 38)), search, tabs, table(30, 24, 14, 12, 10)));
    page('admin/skills/form', 'admin/skills/create admin/skills/:id/edit', () => workspace(title, card(field.repeat(2), grid(2, field.repeat(2)), actions)));
    page('admin/demo/index', 'admin/demo', () => workspace(intro, metrics(3), table(26, 20, 18, 16, 10)));
    page('admin/identity/index', 'admin/identity', () => workspace(title, tabs, card(person, grid(2, bar(100, 176).repeat(2)), field, actions)));
    page('admin/operations/index', 'admin/operations', () => workspace(intro, metrics(2), table(35, 18, 12, 20)));
    page('admin/reports/index', 'admin/reports', () => workspace(title, tabs, table(22, 19, 14, 18, 12)));
    page('admin/reports/show', 'admin/reports/:id', () => workspace(bar(15), intro, card(grid(2, field.repeat(4)), copy, actions)));
    page('admin/reports/conversation', 'admin/reports/:id/conversation', () => workspace(bar(18), intro, thread));

    function render(name) {
        root.dataset.pageName = name;
        root.innerHTML = pages.get(name)?.() ?? site(intro, copy);
    }
    render(root.dataset.pageName);
    loader.addEventListener('destination', ({ detail: path }) => {
        render(path === '/' ? 'welcome' : routes.find(([pattern]) => pattern.test(path))?.[1] ?? 'unknown');
    });
})();
</script>
