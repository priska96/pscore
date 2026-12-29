(function (window, document) {
    'use strict';

    var container = document.getElementById('pca-tech-diff');
    if (!container) {
        return;
    }

    var cfg = window.PCA_TECH_DIFF_CONFIG || {};
    var labels = cfg.labels || {};
    var CONTEXT_LINES = typeof cfg.contextLines === 'number' ? cfg.contextLines : 10;

    var counterEl = document.getElementById('pca-tech-counter');
    var prevBtn = document.getElementById('pca-tech-prev');
    var nextBtn = document.getElementById('pca-tech-next');
    var toggleAllBtn = document.getElementById('pca-tech-toggle-all');

    var hunks = [];
    var foldGroups = [];
    var activeIndex = -1;
    var allExpanded = false;

    function t(key, fallback) {
        return labels[key] || fallback;
    }

    function isChangedRow(row) {
        return !!row.querySelector('.diff-deletedline, .diff-addedline, ins, del');
    }

    function isHeaderRow(row) {
        return !!row.querySelector('th') && !row.querySelector('td');
    }

    function getColspan(table) {
        var rows = table.querySelectorAll('tr');
        var max = 1;
        for (var i = 0; i < rows.length; i++) {
            var cells = rows[i].cells;
            var spanSum = 0;
            for (var j = 0; j < cells.length; j++) {
                spanSum += cells[j].colSpan || 1;
            }
            if (spanSum > max) {
                max = spanSum;
            }
        }
        return max;
    }

    function createFoldRow(colspan, group) {
        var tr = document.createElement('tr');
        tr.className = 'pca-diff-fold-row';

        var td = document.createElement('td');
        td.colSpan = colspan;
        td.className = 'pca-diff-fold-cell';

        var wrap = document.createElement('div');
        wrap.className = 'pca-diff-fold-controls';

        var expandBtn = document.createElement('button');
        expandBtn.type = 'button';
        expandBtn.className = 'pca-diff-fold-btn pca-diff-fold-btn--main';

        var upBtn = document.createElement('button');
        upBtn.type = 'button';
        upBtn.className = 'pca-diff-fold-btn';
        upBtn.textContent = '↑ +10';
        upBtn.title = t('expandUp', 'Show 10 lines above');

        var downBtn = document.createElement('button');
        downBtn.type = 'button';
        downBtn.className = 'pca-diff-fold-btn';
        downBtn.textContent = '↓ +10';
        downBtn.title = t('expandDown', 'Show 10 lines below');

        var collapseBtn = document.createElement('button');
        collapseBtn.type = 'button';
        collapseBtn.className = 'pca-diff-fold-btn pca-diff-fold-btn--collapse';
        collapseBtn.textContent = t('hideUnchanged', 'Hide unchanged lines');

        wrap.appendChild(upBtn);
        wrap.appendChild(expandBtn);
        wrap.appendChild(downBtn);
        wrap.appendChild(collapseBtn);
        td.appendChild(wrap);
        tr.appendChild(td);

        group.foldRow = tr;
        group.expandBtn = expandBtn;
        group.upBtn = upBtn;
        group.downBtn = downBtn;
        group.collapseBtn = collapseBtn;

        expandBtn.addEventListener('click', function () {
            group.startVisible = group.rows.length;
            group.endVisible = 0;
            renderGroup(group);
            updateToggleAllLabel();
        });

        upBtn.addEventListener('click', function () {
            group.startVisible = Math.min(group.rows.length, group.startVisible + CONTEXT_LINES);
            renderGroup(group);
            updateToggleAllLabel();
        });

        downBtn.addEventListener('click', function () {
            group.endVisible = Math.min(group.rows.length, group.endVisible + CONTEXT_LINES);
            renderGroup(group);
            updateToggleAllLabel();
        });

        collapseBtn.addEventListener('click', function () {
            group.startVisible = 0;
            group.endVisible = 0;
            renderGroup(group);
            updateToggleAllLabel();
        });

        return tr;
    }

    function renderGroup(group) {
        var total = group.rows.length;
        var shownTop = Math.min(group.startVisible, total);
        var shownBottom = Math.min(group.endVisible, Math.max(0, total - shownTop));
        var hiddenCount = Math.max(0, total - shownTop - shownBottom);

        for (var i = 0; i < total; i++) {
            var isVisible = i < shownTop || i >= total - shownBottom;
            group.rows[i].classList.toggle('pca-diff-row-hidden', !isVisible);
        }

        if (hiddenCount <= 0) {
            group.foldRow.classList.add('pca-diff-fold-row--expanded');
            group.expandBtn.hidden = true;
            group.upBtn.hidden = true;
            group.downBtn.hidden = true;
            group.collapseBtn.hidden = false;
            group.collapseBtn.textContent = t('hideUnchanged', 'Hide unchanged lines') + ' (' + total + ')';
            // Place collapse bar right before the first row of the group so layout stays predictable.
            if (group.rows[0] && group.rows[0].parentNode) {
                group.rows[0].parentNode.insertBefore(group.foldRow, group.rows[0]);
            }
        } else {
            group.foldRow.classList.remove('pca-diff-fold-row--expanded');
            group.expandBtn.hidden = false;
            group.expandBtn.textContent = '⋯ ' + t('showLines', 'Show') + ' ' + hiddenCount + ' ' + t('unchangedLines', 'unchanged lines');
            group.upBtn.hidden = hiddenCount <= CONTEXT_LINES;
            group.downBtn.hidden = hiddenCount <= CONTEXT_LINES;
            group.collapseBtn.hidden = true;
            // Position fold row right after the last visible top row.
            var anchor = group.rows[shownTop];
            if (anchor && anchor.parentNode) {
                anchor.parentNode.insertBefore(group.foldRow, anchor);
            }
        }
    }

    function processTable(table) {
        var tbody = table.tBodies && table.tBodies[0];
        if (!tbody) {
            return;
        }

        var allRows = Array.prototype.slice.call(tbody.rows);
        var dataRows = allRows.filter(function (row) {
            return !isHeaderRow(row) && !row.classList.contains('pca-diff-fold-row');
        });

        if (!dataRows.length) {
            return;
        }

        var changedFlags = dataRows.map(isChangedRow);
        var keepFlags = new Array(dataRows.length);
        var hasAnyChange = false;
        var i, j;

        for (i = 0; i < dataRows.length; i++) {
            keepFlags[i] = false;
        }

        // Mark changed rows and CONTEXT_LINES before/after each change as visible.
        for (i = 0; i < dataRows.length; i++) {
            if (!changedFlags[i]) {
                continue;
            }
            hasAnyChange = true;
            var from = Math.max(0, i - CONTEXT_LINES);
            var to = Math.min(dataRows.length - 1, i + CONTEXT_LINES);
            for (j = from; j <= to; j++) {
                keepFlags[j] = true;
            }
        }

        // Group nearby changed rows (gap <= 2 unchanged rows) into jump hunks.
        var currentHunk = null;
        var lastChangedIdx = -10;
        for (i = 0; i < dataRows.length; i++) {
            if (changedFlags[i]) {
                if (!currentHunk || i - lastChangedIdx > 3) {
                    currentHunk = {rows: [], table: table};
                    hunks.push(currentHunk);
                }
                currentHunk.rows.push(dataRows[i]);
                lastChangedIdx = i;
            }
        }

        if (!hasAnyChange) {
            return;
        }

        // Collapse contiguous runs of hidden unchanged rows.
        var colspan = getColspan(table);
        i = 0;
        while (i < dataRows.length) {
            if (keepFlags[i]) {
                i++;
                continue;
            }
            var run = [];
            while (i < dataRows.length && !keepFlags[i]) {
                run.push(dataRows[i]);
                i++;
            }
            // Do not fold a single line — only fold 2 or more hidden lines.
            if (run.length < 2) {
                continue;
            }
            var group = {
                rows: run,
                startVisible: 0,
                endVisible: 0,
                foldRow: null,
                expandBtn: null,
                upBtn: null,
                downBtn: null,
                collapseBtn: null
            };
            var foldRow = createFoldRow(colspan, group);
            run[0].parentNode.insertBefore(foldRow, run[0]);
            foldGroups.push(group);
            renderGroup(group);
        }
    }

    function updateCounter() {
        if (!counterEl) {
            return;
        }
        var total = hunks.length;
        if (total === 0) {
            counterEl.textContent = t('noChanges', '0 changes');
            if (prevBtn) { prevBtn.disabled = true; }
            if (nextBtn) { nextBtn.disabled = true; }
            return;
        }

        if (activeIndex < 0) {
            counterEl.textContent = total + ' ' + (total === 1 ? t('changeSingular', 'change') : t('changesPlural', 'changes'));
        } else {
            counterEl.textContent = t('changeLabel', 'Change') + ' ' + (activeIndex + 1) + ' / ' + total;
        }
        if (prevBtn) { prevBtn.disabled = false; }
        if (nextBtn) { nextBtn.disabled = false; }
    }

    function updateToggleAllLabel() {
        if (!toggleAllBtn) {
            return;
        }
        if (!foldGroups.length) {
            toggleAllBtn.hidden = true;
            return;
        }
        var anyHidden = foldGroups.some(function (g) {
            return g.startVisible + g.endVisible < g.rows.length;
        });
        allExpanded = !anyHidden;
        toggleAllBtn.textContent = allExpanded
            ? t('collapseAll', 'Collapse unchanged lines')
            : t('expandAll', 'Expand all unchanged lines');
    }

    function clearHunkFocus() {
        var focused = container.querySelectorAll('.pca-tech-hunk-focus');
        for (var i = 0; i < focused.length; i++) {
            focused[i].classList.remove('pca-tech-hunk-focus');
        }
    }

    function openParentDetails(el) {
        var node = el.parentElement;
        while (node && node !== container) {
            if (node.tagName === 'DETAILS' && !node.open) {
                node.open = true;
            }
            node = node.parentElement;
        }
    }

    function jumpToHunk(delta) {
        if (!hunks.length) {
            return;
        }
        activeIndex = (activeIndex + delta + hunks.length) % hunks.length;
        var hunk = hunks[activeIndex];
        clearHunkFocus();

        for (var i = 0; i < hunk.rows.length; i++) {
            hunk.rows[i].classList.add('pca-tech-hunk-focus');
        }

        var firstRow = hunk.rows[0];
        if (firstRow) {
            openParentDetails(firstRow);
            firstRow.scrollIntoView({behavior: 'smooth', block: 'center'});
        }

        updateCounter();
    }

    function toggleAllFolds() {
        var expand = !allExpanded;
        for (var i = 0; i < foldGroups.length; i++) {
            var group = foldGroups[i];
            group.startVisible = expand ? group.rows.length : 0;
            group.endVisible = 0;
            renderGroup(group);
        }
        updateToggleAllLabel();
    }

    var tables = container.querySelectorAll('table.diff');
    for (var tIdx = 0; tIdx < tables.length; tIdx++) {
        processTable(tables[tIdx]);
    }

    updateCounter();
    updateToggleAllLabel();

    if (prevBtn) {
        prevBtn.addEventListener('click', function () { jumpToHunk(-1); });
    }
    if (nextBtn) {
        nextBtn.addEventListener('click', function () { jumpToHunk(1); });
    }
    if (toggleAllBtn) {
        toggleAllBtn.addEventListener('click', toggleAllFolds);
    }

    document.addEventListener('keydown', function (event) {
        if (event.altKey || event.ctrlKey || event.metaKey) {
            return;
        }
        var tag = event.target && event.target.tagName ? event.target.tagName.toLowerCase() : '';
        if (tag === 'input' || tag === 'textarea' || tag === 'select' || (event.target && event.target.isContentEditable)) {
            return;
        }
        if (event.key === 'n' || event.key === 'j') {
            jumpToHunk(1);
        } else if (event.key === 'p' || event.key === 'k') {
            jumpToHunk(-1);
        }
    });
})(window, document);
