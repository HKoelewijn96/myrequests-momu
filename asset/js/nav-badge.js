/**
 * MyRequests — navigation badge
 *
 * Finds every link in the page whose URL ends with "/my-requests" and appends
 * a small red counter badge showing how many items are currently in the
 * visitor's selection. If the selection is empty, no badge is shown.
 *
 * The count comes from window.MyRequestsBadge which is set by Module.php
 * on every public site page.
 */
(function () {
    'use strict';

    var data = window.MyRequestsBadge || { count: 0, max: 5 };
    var count = parseInt(data.count, 10) || 0;

    // Add the styles once per page (always, so AJAX updates can create badges)
    if (!document.getElementById('myreq-badge-styles')) {
        var style = document.createElement('style');
        style.id = 'myreq-badge-styles';
        style.textContent = [
            '.myreq-nav-badge {',
            '  display: inline-block;',
            '  min-width: 18px;',
            '  height: 18px;',
            '  padding: 0 5px;',
            '  margin-left: 6px;',
            '  background: #c8102e;',
            '  color: #fff;',
            '  border-radius: 10px;',
            '  font-family: Arial, sans-serif;',
            '  font-size: 11px;',
            '  font-weight: 700;',
            '  line-height: 18px;',
            '  text-align: center;',
            '  vertical-align: middle;',
            '  box-sizing: border-box;',
            '}'
        ].join('\n');
        document.head.appendChild(style);
    }

    function addBadges() {
        var links = document.querySelectorAll('a[href]');
        links.forEach(function (link) {
            var href = link.getAttribute('href') || '';
            if (!/\/my-requests\/?$/.test(href)) return;
            if (link.querySelector('.myreq-nav-badge')) return;

            var badge = document.createElement('span');
            badge.className = 'myreq-nav-badge';
            badge.textContent = count;
            badge.title = count + ' item' + (count === 1 ? '' : 's') + ' in your request list';
            link.appendChild(badge);
        });
    }

    // Global function so AJAX add/remove can update the badge without a page reload
    window.MyRequestsUpdateBadge = function (newCount) {
        var badges = document.querySelectorAll('.myreq-nav-badge');
        if (newCount <= 0) {
            badges.forEach(function (b) { b.remove(); });
            return;
        }
        if (badges.length === 0) {
            count = newCount;
            addBadges();
        } else {
            badges.forEach(function (b) {
                b.textContent = newCount;
                b.title = newCount + ' item' + (newCount === 1 ? '' : 's') + ' in your request list';
            });
        }
    };

    if (count > 0) {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', addBadges);
        } else {
            addBadges();
        }
    }
})();
