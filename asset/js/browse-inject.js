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
        '}',
        '.myreq-browse-btn:hover {',
        '  background: #c8102e; color: #fff;',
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

            var btn = document.createElement('a');
            btn.className = 'myreq-browse-btn';
            btn.textContent = buttonLabel;
            btn.href = cfg.addUrlTemplate.replace('ITEMID', itemId);
            btn.title = 'Add to My Requests';
            btn.addEventListener('click', function (e) { e.stopPropagation(); });

            container.appendChild(btn);
        });
    }

    function run() {
        var ids = cfg.selectedIds || [];
        console.log('[MyRequests] selection has', ids.length, 'item(s):', ids);
        injectButtons(ids);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', run);
    } else {
        run();
    }
})();
