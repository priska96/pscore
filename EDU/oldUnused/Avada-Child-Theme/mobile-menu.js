// Avada populates the mobile navigation after the initial page render.
(function () {
    function init() {
        document.querySelectorAll('.fusion-flyout-mobile-menu').forEach(function (menu) {
            function refresh() {
                menu.querySelectorAll('.menu-item-has-children').forEach(function (item) {
                    var submenu = item.querySelector(':scope > .sub-menu');
                    if (!submenu || item.querySelector(':scope > .caret')) return;

                    var button = document.createElement('button');
                    var link = item.querySelector(':scope > a');
                    var label = document.documentElement.lang.startsWith('ko') ? '하위 메뉴' : 'Submenu';
                    button.type = 'button';
                    button.className = 'caret';
                    button.style.cssText = 'padding:0;background:transparent;cursor:pointer';
                    button.setAttribute('aria-label', label + ' ' + (link ? link.textContent.trim() : ''));
                    button.setAttribute('aria-expanded', String(submenu.classList.contains('active')));
                    item.insertBefore(button, submenu);
                });
            }

            menu.addEventListener('click', function (event) {
                var button = event.target.closest('button.caret');
                if (!button) return;
                var item = button.parentElement;
                var submenu = item.querySelector(':scope > .sub-menu');
                if (!submenu) return;
                var open = submenu.classList.toggle('active');
                item.classList.toggle('active', open);
                button.setAttribute('aria-expanded', String(open));
            });
            refresh();
            new MutationObserver(refresh).observe(menu, {childList: true, subtree: true});
        });
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
})();
