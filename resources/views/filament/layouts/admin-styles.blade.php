<style>
    /* Esthetic Renovations admin — custom widget styles */
    .er-stack { display: flex; flex-direction: column; gap: 1rem; }
    .er-quick-grid { list-style: none; padding: 0; margin: 0; display: grid; grid-template-columns: repeat(auto-fit, minmax(16rem, 1fr)); gap: .125rem; }
    .er-quick-action { display: flex; align-items: center; gap: .75rem; padding: .625rem .75rem; border-radius: .375rem; text-decoration: none; color: inherit; transition: background-color .1s; }
    .er-quick-action:hover { background: rgb(0 0 0 / 0.04); }
    html.dark .er-quick-action:hover { background: rgb(255 255 255 / 0.04); }
    .er-quick-icon { display: inline-flex; align-items: center; justify-content: center; height: 2rem; width: 2rem; flex: none; border: 1px solid rgb(0 0 0 / .1); border-radius: .375rem; color: rgb(75 85 99); }
    html.dark .er-quick-icon { border-color: rgb(255 255 255 / .1); color: rgb(156 163 175); }
    .er-quick-icon svg { height: 1rem; width: 1rem; }
    .er-quick-body { flex: 1; min-width: 0; }
    .er-quick-label { display: block; font-size: .875rem; font-weight: 500; color: rgb(17 24 39); line-height: 1.3; }
    html.dark .er-quick-label { color: rgb(243 244 246); }
    .er-quick-desc { display: block; font-size: .75rem; color: rgb(107 114 128); line-height: 1.3; margin-top: .125rem; }
    html.dark .er-quick-desc { color: rgb(156 163 175); }
    .er-quick-chevron { height: 1rem; width: 1rem; color: rgb(156 163 175); flex: none; }

    .er-readiness-progress { height: .375rem; width: 100%; overflow: hidden; border-radius: 9999px; background: rgb(0 0 0 / .08); }
    html.dark .er-readiness-progress { background: rgb(255 255 255 / .1); }
    .er-readiness-progress-bar { height: .375rem; border-radius: 9999px; background: var(--primary-600, #a4532a); transition: width .3s; }
    .er-readiness-list { list-style: none; padding: 0; margin: 0; font-size: .875rem; }
    .er-readiness-item { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: .625rem 0; border-top: 1px solid rgb(0 0 0 / .08); }
    html.dark .er-readiness-item { border-top-color: rgb(255 255 255 / .08); }
    .er-readiness-item-head { display: flex; align-items: center; gap: .75rem; min-width: 0; }
    .er-readiness-icon { height: 1.125rem; width: 1.125rem; color: rgb(156 163 175); flex: none; }
    .er-readiness-label { color: rgb(17 24 39); margin: 0; font-size: .875rem; }
    html.dark .er-readiness-label { color: rgb(243 244 246); }
    .er-readiness-hint { color: rgb(107 114 128); margin: 0; font-size: .75rem; }
    html.dark .er-readiness-hint { color: rgb(156 163 175); }
    .er-readiness-fix { flex: none; font-size: .8125rem; font-weight: 500; color: var(--primary-600, #a4532a); text-decoration: none; }
    .er-readiness-fix:hover { text-decoration: underline; }
    .er-readiness-done { font-size: .8125rem; border-top: 1px solid rgb(0 0 0 / .08); padding-top: .75rem; color: rgb(107 114 128); }
    html.dark .er-readiness-done { border-top-color: rgb(255 255 255 / .08); color: rgb(156 163 175); }
    .er-readiness-done summary { cursor: pointer; }
    .er-readiness-done ul { list-style: none; padding: 0; margin: .5rem 0 0; display: flex; flex-direction: column; gap: .25rem; }
    .er-readiness-done li { display: flex; align-items: center; gap: .5rem; }
    .er-readiness-done svg { height: .875rem; width: .875rem; flex: none; }
    .er-readiness-count { font-size: .875rem; font-weight: 500; color: rgb(107 114 128); }
    html.dark .er-readiness-count { color: rgb(156 163 175); }

    .er-sidebar-footer { padding: .5rem 1rem 1rem; font-size: .75rem; color: rgb(107 114 128); }
    .er-sidebar-footer a { color: rgb(55 65 81); font-weight: 500; text-decoration: none; }
    .er-sidebar-footer a:hover { text-decoration: underline; }
    html.dark .er-sidebar-footer a { color: rgb(209 213 219); }

    .er-topbar-link { display: inline-flex; align-items: center; gap: .375rem; font-size: .8125rem; font-weight: 500; color: rgb(107 114 128); text-decoration: none; padding: .375rem .625rem; border-radius: .375rem; }
    .er-topbar-link:hover { color: rgb(17 24 39); background: rgb(0 0 0 / .04); }
    html.dark .er-topbar-link:hover { color: rgb(243 244 246); background: rgb(255 255 255 / .04); }
    .er-topbar-link svg { height: 1rem; width: 1rem; }
    .er-topbar-label { display: none; }
    @media (min-width: 640px) { .er-topbar-label { display: inline; } }
</style>
