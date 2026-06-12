/**
 * MyRequests — browse page button injection
 *
 * Items that are already in the visitor's selection get NO button — cleaner
 * than a disabled "Added" state and impossible to click twice by mistake.
 *
 * Configuration comes from window.MyRequestsConfig, set by Module.php:
 *   - selectedIds:    array of item IDs currently in the selection
 *   - addUrlTemplate: URL template with ITEMID placeholder
 *   - buttonLabel:    text shown on the button (configurable via admin)
 */
(function () {
    'use strict';

    var cfg = window.MyRequestsConfig || {};
    if (!cfg.addUrlTemplate) return;

    var buttonLabel = cfg.buttonLabel || '+ Request';

    // ---- Styles ----
    var style = document.createElement('style');
    style.textContent = [
        '.myreq-browse-btn {',
        '  position: absolute;',
        '  top: 8px; left: 8px;',
        '  z-index: 10;',
        '  font-family: Arial, sans-serif;',
        '  font-size: 11px;',
        '  font-weight: 700;',
        '  padding: 3px 8px;',
        '  border-radius: 3px;',
        '  text-decoration: none;',
        '  line-height: 1.4;',
        '  letter-spacing: 0.03em;',
        '  transition: background 0.15s, color 0.15s;',
        '  pointer-events: auto;',
        '  background: #fff; color: #c8102e; border: 1px solid #c8102e;',
        '  text-transform: none;',
        '}',
        '.myreq-browse-btn:hover {',
        '  background: #c8102e; color: #fff;',
        '}',
        '.myreq-browse-btn--disabled {',
        '  background: #e8e8e8; color: #999; border-color: #ccc;',
        '  cursor: default;',
        '}',
        '.myreq-browse-btn--disabled:hover {',
        '  background: #e8e8e8; color: #999;',
        '}',
        '.myreq-max-tip {',
        '  position: absolute;',
        '  top: calc(100% + 5px); left: 0;',
        '  background: #333; color: #fff;',
        '  font-size: 11px; font-weight: 400;',
        '  padding: 4px 8px;',
        '  border-radius: 3px;',
        '  white-space: nowrap;',
        '  pointer-events: none;',
        '  z-index: 20;',
        '}',
        '.myreq-has-btn { position: relative; }'
    ].join('\n');
    document.head.appendChild(style);

    function extractItemId(href) {
        if (!href) return null;
        var m = href.match(/\/item\/(\d+)(?:[\/?#]|$)/);
        return m ? parseInt(m[1], 10) : null;
    }

    function findThumbnailContainer(link) {
        if (link.querySelector('img')) return link;
        var el = link.parentElement;
        var steps = 0;
        while (el && steps < 4) {
            if (el.querySelector && el.querySelector(':scope > img, :scope > figure img, :scope > picture img, :scope > a img')) {
                return el;
            }
            el = el.parentElement;
            steps++;
        }
        return null;
    }

    function injectButtons(selectedIds) {
        var selectedSet = {};
        selectedIds.forEach(function (id) { selectedSet[id] = true; });

        var itemLinks = document.querySelectorAll('a[href*="/item/"]');
        var handledContainers = new WeakSet();

        itemLinks.forEach(function (link) {
            var itemId = extractItemId(link.getAttribute('href'));
            if (!itemId) return;

            // Skip items that are already in the selection
            if (selectedSet[itemId]) return;

            var container = findThumbnailContainer(link);
            if (!container) return;

            if (handledContainers.has(container)) return;
            if (container.querySelector(':scope > .myreq-browse-btn')) return;

            handledContainers.add(container);
            container.classList.add('myreq-has-btn');

            var btn = document.createElement('button');
            btn.className = 'myreq-browse-btn';
            btn.textContent = buttonLabel;
            btn.title = 'Add to My Requests';
            btn.type = 'button';
            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                e.preventDefault();
                var url = cfg.addUrlTemplate.replace('ITEMID', itemId);
                fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(function (r) { return r.json(); })
                    .then(function (data) {
                        if (data.success) {
                            container.classList.remove('myreq-has-btn');
                            btn.remove();
                            if (window.MyRequestsUpdateBadge) window.MyRequestsUpdateBadge(data.count);
                            if (data.count >= data.max) convertToDisabled(data.max);
                        } else if (data.error === 'max_reached') {
                            if (window.MyRequestsUpdateBadge) window.MyRequestsUpdateBadge(data.count);
                            convertToDisabled(data.max);
                        }
                    })
                    .catch(function () {});
            });

            container.appendChild(btn);
        });
    }

    function convertToDisabled(max) {
        document.querySelectorAll('.myreq-browse-btn:not(.myreq-browse-btn--disabled)').forEach(function (b) {
            b.textContent = 'Max reached';
            b.classList.add('myreq-browse-btn--disabled');
            b.removeAttribute('href');
            b.replaceWith(b.cloneNode(true)); // strip old listeners
        });
        // re-attach click listeners on the now-disabled buttons
        document.querySelectorAll('.myreq-browse-btn--disabled').forEach(function (b) {
            b.addEventListener('click', function (e) {
                e.stopPropagation();
                showMaxTip(b, max);
            });
        });
    }

    function showMaxTip(btn, max) {
        var existing = btn.querySelector('.myreq-max-tip');
        if (existing) return;
        var tip = document.createElement('span');
        tip.className = 'myreq-max-tip';
        tip.textContent = 'Maximum of ' + max + ' objects reached';
        btn.appendChild(tip);
        setTimeout(function () { if (tip.parentNode) tip.remove(); }, 2500);
    }

    function injectDisabledButtons(selectedIds, max) {
        var selectedSet = {};
        selectedIds.forEach(function (id) { selectedSet[id] = true; });

        var itemLinks = document.querySelectorAll('a[href*="/item/"]');
        var handledContainers = new WeakSet();

        itemLinks.forEach(function (link) {
            var itemId = extractItemId(link.getAttribute('href'));
            if (!itemId) return;
            if (selectedSet[itemId]) return;

            var container = findThumbnailContainer(link);
            if (!container) return;
            if (handledContainers.has(container)) return;
            if (container.querySelector(':scope > .myreq-browse-btn')) return;

            handledContainers.add(container);
            container.classList.add('myreq-has-btn');

            var btn = document.createElement('span');
            btn.className = 'myreq-browse-btn myreq-browse-btn--disabled';
            btn.textContent = 'Max reached';
            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                showMaxTip(btn, max);
            });

            container.appendChild(btn);
        });
    }

    function run() {
        var ids = cfg.selectedIds || [];
        var max = cfg.max || 5;

        if (ids.length >= max) {
            injectDisabledButtons(ids, max);
            return;
        }

        injectButtons(ids);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', run);
    } else {
        run();
    }
})();
