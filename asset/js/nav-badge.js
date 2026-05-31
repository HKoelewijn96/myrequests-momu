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

    // Nothing to show if the selection is empty
    if (count <= 0) return;

    // Add the styles once per page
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
        // Find any link that points to a "/my-requests" URL
        var links = document.querySelectorAll('a[href]');
        var added = 0;
        links.forEach(function (link) {
            var href = link.getAttribute('href') || '';
            // Match URLs ending in /my-requests (optionally with a trailing slash)
            if (!/\/my-requests\/?$/.test(href)) return;
            // Don't add twice
            if (link.querySelector('.myreq-nav-badge')) return;

            var badge = document.createElement('span');
            badge.className = 'myreq-nav-badge';
            badge.textContent = count;
            badge.title = count + ' item' + (count === 1 ? '' : 's') + ' in your request list';
            link.appendChild(badge);
            added++;
        });
        if (added === 0) {
            console.log('[MyRequests] nav badge: no "My Requests" link found in the page');
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', addBadges);
    } else {
        addBadges();
    }
})();
