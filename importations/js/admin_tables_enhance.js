/**
 * Admin — badges # ronds noirs sur la 1re colonne des tableaux (si pas déjà présents).
 */
(function () {
    'use strict';

    function enhanceAdminTableRanks() {
        var tables = document.querySelectorAll('.content_userspace .ulif-admin-table tbody');
        tables.forEach(function (tbody) {
            tbody.querySelectorAll('tr').forEach(function (row) {
                var firstCell = row.querySelector('td:first-child');
                if (!firstCell || firstCell.querySelector('.ulif-admin-rank-badge')) {
                    return;
                }

                var text = (firstCell.textContent || '').trim();
                if (!/^\d+$/.test(text)) {
                    return;
                }

                firstCell.innerHTML = '';
                var badge = document.createElement('span');
                badge.className = 'ulif-admin-rank-badge';
                badge.textContent = text;
                firstCell.appendChild(badge);
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', enhanceAdminTableRanks);
    } else {
        enhanceAdminTableRanks();
    }
})();
