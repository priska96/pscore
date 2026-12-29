(function (window, document) {
    'use strict';

    var labels = (window.PCA_COMPARE_CONFIG && window.PCA_COMPARE_CONFIG.labels) || {};
    var leftFrame = document.getElementById('pca-frame-current');
    var rightFrame = document.getElementById('pca-frame-proposed');
    var summaryEl = document.getElementById('pca-compare-summary');
    var toggleHighlight = document.getElementById('pca-toggle-highlight');
    var toggleSync = document.getElementById('pca-toggle-sync');
    var prevBtn = document.getElementById('pca-jump-prev');
    var nextBtn = document.getElementById('pca-jump-next');
    var viewportBtns = document.querySelectorAll('[data-pca-viewport]');
    var gridEl = document.getElementById('pca-compare-grid');

    if (!leftFrame || !rightFrame) {
        return;
    }

    var state = {
        leftLoaded: false,
        rightLoaded: false,
        syncingScroll: false,
        diffPairs: [],
        activeIndex: -1
    };

    function t(key, fallback) {
        return labels[key] || fallback;
    }

    function normalizeText(value) {
        return String(value || '').replace(/\s+/g, ' ').trim();
    }

    function tokenizeWords(text) {
        return String(text || '').match(/\S+|\s+/g) || [];
    }

    function lcsDiffTokens(oldTokens, newTokens) {
        var m = oldTokens.length;
        var n = newTokens.length;

        // Guard against very large blocks stalling the browser.
        if (m * n > 60000) {
            return null;
        }

        var dp = new Array(m + 1);
        for (var i = 0; i <= m; i++) {
            dp[i] = new Int32Array(n + 1);
        }

        for (var r = m - 1; r >= 0; r--) {
            for (var c = n - 1; c >= 0; c--) {
                if (oldTokens[r] === newTokens[c]) {
                    dp[r][c] = dp[r + 1][c + 1] + 1;
                } else {
                    dp[r][c] = dp[r + 1][c] >= dp[r][c + 1] ? dp[r + 1][c] : dp[r][c + 1];
                }
            }
        }

        var ops = [];
        var a = 0;
        var b = 0;
        while (a < m && b < n) {
            if (oldTokens[a] === newTokens[b]) {
                ops.push({type: 'eq', value: oldTokens[a]});
                a++;
                b++;
            } else if (dp[a + 1][b] >= dp[a][b + 1]) {
                ops.push({type: 'del', value: oldTokens[a]});
                a++;
            } else {
                ops.push({type: 'ins', value: newTokens[b]});
                b++;
            }
        }
        while (a < m) {
            ops.push({type: 'del', value: oldTokens[a++]});
        }
        while (b < n) {
            ops.push({type: 'ins', value: newTokens[b++]});
        }
        return ops;
    }

    function escapeHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function applyInlineWordDiff(el, doc, ops, mode) {
        if (!el || !ops || !ops.length) {
            return;
        }

        // Only replace text directly when the element contains simple inline content
        // (no nested images, links, buttons, forms, iframes, or SVGs).
        if (el.querySelector('a, img, svg, iframe, video, audio, form, input, button, picture')) {
            return;
        }

        var targetTag = mode === 'del' ? 'del' : 'ins';
        var ignoreTag = mode === 'del' ? 'ins' : 'del';
        var markClass = mode === 'del' ? 'pca-diff-del' : 'pca-diff-ins';

        var frag = doc.createDocumentFragment();
        var buffer = '';
        var bufferMarked = false;

        function flush() {
            if (!buffer) {
                return;
            }
            if (bufferMarked && buffer.trim() !== '') {
                var mark = doc.createElement('mark');
                mark.className = markClass;
                mark.textContent = buffer;
                frag.appendChild(mark);
            } else {
                frag.appendChild(doc.createTextNode(buffer));
            }
            buffer = '';
        }

        for (var i = 0; i < ops.length; i++) {
            var op = ops[i];
            if (op.type === ignoreTag) {
                continue;
            }
            var shouldMark = op.type === targetTag;
            if (shouldMark !== bufferMarked) {
                flush();
                bufferMarked = shouldMark;
            }
            buffer += op.value;
        }
        flush();

        // Preserve any existing badge we might add separately.
        el.innerHTML = '';
        el.appendChild(frag);
    }

    function addBadge(el, doc, type, customText) {
        if (!el || el.querySelector(':scope > .pca-hl-badge')) {
            return;
        }
        var badge = doc.createElement('span');
        badge.className = 'pca-hl-badge pca-hl-badge--' + type;
        if (customText) {
            badge.textContent = customText;
        } else if (type === 'added') {
            badge.textContent = t('added', 'Added');
        } else if (type === 'removed') {
            badge.textContent = t('removed', 'Removed');
        } else {
            badge.textContent = t('changed', 'Changed');
        }
        el.appendChild(badge);
    }

    function getSignatureImages(el) {
        var imgs = el.querySelectorAll('img');
        var list = [];
        for (var i = 0; i < imgs.length; i++) {
            list.push((imgs[i].currentSrc || imgs[i].getAttribute('src') || '').trim());
        }
        return list;
    }

    function getSignatureLinks(el) {
        var links = el.querySelectorAll('a[href]');
        var list = [];
        for (var i = 0; i < links.length; i++) {
            list.push(links[i].getAttribute('href') || '');
        }
        return list;
    }

    function getBgImage(el, win) {
        try {
            var bg = win.getComputedStyle(el).backgroundImage || '';
            return bg === 'none' ? '' : bg;
        } catch (e) {
            return '';
        }
    }

    function pickBestTextContainer(el) {
        var candidate = el.querySelector('h1 a, h2 a, h3 a, h4 a, h5 a, h6 a, .elementor-heading-title a, .elementor-button-text, h1, h2, h3, h4, h5, h6, .elementor-heading-title, p, li, blockquote');
        if (candidate && normalizeText(candidate.textContent) === normalizeText(el.textContent)) {
            return candidate;
        }
        return el;
    }

    function markChangedImages(leftEl, rightEl, leftDoc, rightDoc, stats) {
        var leftImgs = leftEl.querySelectorAll('img');
        var rightImgs = rightEl.querySelectorAll('img');
        var max = Math.max(leftImgs.length, rightImgs.length);
        var changed = false;

        for (var i = 0; i < max; i++) {
            var lImg = leftImgs[i] || null;
            var rImg = rightImgs[i] || null;
            var lSrc = lImg ? (lImg.currentSrc || lImg.getAttribute('src') || '').trim() : '';
            var rSrc = rImg ? (rImg.currentSrc || rImg.getAttribute('src') || '').trim() : '';
            if (lImg && !rImg) {
                lImg.setAttribute('data-pca-img-diff', 'removed');
                changed = true;
                stats.images++;
            } else if (!lImg && rImg) {
                rImg.setAttribute('data-pca-img-diff', 'added');
                changed = true;
                stats.images++;
            } else if (lSrc !== rSrc) {
                lImg.setAttribute('data-pca-img-diff', 'removed');
                rImg.setAttribute('data-pca-img-diff', 'changed');
                changed = true;
                stats.images++;
            }
        }

        return changed;
    }

    function compareElementPair(leftEl, rightEl, leftDoc, rightDoc, leftWin, rightWin, stats) {
        var lText = normalizeText(leftEl.textContent);
        var rText = normalizeText(rightEl.textContent);
        var lLinks = getSignatureLinks(leftEl).join('|');
        var rLinks = getSignatureLinks(rightEl).join('|');
        var lBg = getBgImage(leftEl, leftWin);
        var rBg = getBgImage(rightEl, rightWin);
        var imgChanged = markChangedImages(leftEl, rightEl, leftDoc, rightDoc, stats);

        var textChanged = lText !== rText;
        var linkChanged = lLinks !== rLinks;
        var bgChanged = lBg !== rBg;

        if (!textChanged && !linkChanged && !bgChanged && !imgChanged) {
            return false;
        }

        leftEl.setAttribute('data-pca-diff', 'changed');
        rightEl.setAttribute('data-pca-diff', 'changed');

        var badgeLabel = imgChanged && !textChanged
            ? t('imageChanged', 'Image changed')
            : (linkChanged && !textChanged && !imgChanged ? t('linkChanged', 'Link changed') : t('changed', 'Changed'));

        if (textChanged) {
            var lTarget = pickBestTextContainer(leftEl);
            var rTarget = pickBestTextContainer(rightEl);
            var ops = lcsDiffTokens(tokenizeWords(lTarget.textContent), tokenizeWords(rTarget.textContent));
            if (ops) {
                applyInlineWordDiff(lTarget, leftDoc, ops, 'del');
                applyInlineWordDiff(rTarget, rightDoc, ops, 'ins');
            }
        }

        if (linkChanged) {
            leftEl.setAttribute('title', t('oldLink', 'Current link') + ': ' + lLinks);
            rightEl.setAttribute('title', t('newLink', 'Proposed link') + ': ' + rLinks);
        }

        addBadge(leftEl, leftDoc, 'changed', badgeLabel);
        addBadge(rightEl, rightDoc, 'changed', badgeLabel);

        stats.changed++;
        state.diffPairs.push({left: leftEl, right: rightEl});
        return true;
    }

    function compareElementorWidgets(leftRoot, rightRoot, leftDoc, rightDoc, leftWin, rightWin, stats) {
        var leftWidgets = leftRoot.querySelectorAll('.elementor-widget[data-id]');
        var rightWidgets = rightRoot.querySelectorAll('.elementor-widget[data-id]');

        if (!leftWidgets.length && !rightWidgets.length) {
            return false;
        }

        var leftMap = {};
        var rightMap = {};
        var i;

        for (i = 0; i < leftWidgets.length; i++) {
            leftMap[leftWidgets[i].getAttribute('data-id')] = leftWidgets[i];
        }
        for (i = 0; i < rightWidgets.length; i++) {
            rightMap[rightWidgets[i].getAttribute('data-id')] = rightWidgets[i];
        }

        var seen = {};
        for (i = 0; i < rightWidgets.length; i++) {
            var rId = rightWidgets[i].getAttribute('data-id');
            seen[rId] = true;
            if (!leftMap[rId]) {
                rightWidgets[i].setAttribute('data-pca-diff', 'added');
                addBadge(rightWidgets[i], rightDoc, 'added');
                stats.added++;
                state.diffPairs.push({left: null, right: rightWidgets[i]});
            } else {
                compareElementPair(leftMap[rId], rightWidgets[i], leftDoc, rightDoc, leftWin, rightWin, stats);
            }
        }

        for (i = 0; i < leftWidgets.length; i++) {
            var lId = leftWidgets[i].getAttribute('data-id');
            if (!rightMap[lId]) {
                leftWidgets[i].setAttribute('data-pca-diff', 'removed');
                addBadge(leftWidgets[i], leftDoc, 'removed');
                stats.removed++;
                state.diffPairs.push({left: leftWidgets[i], right: null});
            }
        }

        // Also check container/section background images on matched data-id elements.
        var leftContainers = leftRoot.querySelectorAll('[data-id]:not(.elementor-widget)');
        var rightContainers = rightRoot.querySelectorAll('[data-id]:not(.elementor-widget)');
        var rcMap = {};
        for (i = 0; i < rightContainers.length; i++) {
            rcMap[rightContainers[i].getAttribute('data-id')] = rightContainers[i];
        }
        for (i = 0; i < leftContainers.length; i++) {
            var cId = leftContainers[i].getAttribute('data-id');
            var rc = rcMap[cId];
            if (!rc) {
                continue;
            }
            if (getBgImage(leftContainers[i], leftWin) !== getBgImage(rc, rightWin)) {
                leftContainers[i].setAttribute('data-pca-diff', 'changed');
                rc.setAttribute('data-pca-diff', 'changed');
                addBadge(leftContainers[i], leftDoc, 'changed', t('bgChanged', 'Background changed'));
                addBadge(rc, rightDoc, 'changed', t('bgChanged', 'Background changed'));
                stats.changed++;
                state.diffPairs.push({left: leftContainers[i], right: rc});
            }
        }

        return true;
    }

    function compareSemanticBlocks(leftRoot, rightRoot, leftDoc, rightDoc, leftWin, rightWin, stats) {
        var selector = 'h1, h2, h3, h4, h5, h6, p, li, blockquote, figure, pre, tr';
        var leftNodes = Array.prototype.slice.call(leftRoot.querySelectorAll(selector)).filter(function (el) {
            return el.getAttribute('data-pca-role') !== 'page-title' && !el.parentElement.closest('blockquote, figure');
        });
        var rightNodes = Array.prototype.slice.call(rightRoot.querySelectorAll(selector)).filter(function (el) {
            return el.getAttribute('data-pca-role') !== 'page-title' && !el.parentElement.closest('blockquote, figure');
        });

        var sig = function (el) {
            return el.tagName + '::' + normalizeText(el.textContent) + '::' + getSignatureImages(el).join('|') + '::' + getSignatureLinks(el).join('|');
        };

        var lSigs = leftNodes.map(sig);
        var rSigs = rightNodes.map(sig);
        var m = lSigs.length;
        var n = rSigs.length;

        if (m * n > 40000) {
            var min = Math.min(m, n);
            for (var k = 0; k < min; k++) {
                compareElementPair(leftNodes[k], rightNodes[k], leftDoc, rightDoc, leftWin, rightWin, stats);
            }
            return;
        }

        var dp = new Array(m + 1);
        for (var i = 0; i <= m; i++) {
            dp[i] = new Int32Array(n + 1);
        }
        for (var r = m - 1; r >= 0; r--) {
            for (var c = n - 1; c >= 0; c--) {
                dp[r][c] = lSigs[r] === rSigs[c]
                    ? dp[r + 1][c + 1] + 1
                    : Math.max(dp[r + 1][c], dp[r][c + 1]);
            }
        }

        var a = 0;
        var b = 0;
        var pendingLeft = [];
        var pendingRight = [];

        function flushPending() {
            var pairCount = Math.min(pendingLeft.length, pendingRight.length);
            for (var p = 0; p < pairCount; p++) {
                compareElementPair(pendingLeft[p], pendingRight[p], leftDoc, rightDoc, leftWin, rightWin, stats);
            }
            for (var l = pairCount; l < pendingLeft.length; l++) {
                pendingLeft[l].setAttribute('data-pca-diff', 'removed');
                addBadge(pendingLeft[l], leftDoc, 'removed');
                stats.removed++;
                state.diffPairs.push({left: pendingLeft[l], right: null});
            }
            for (var ri = pairCount; ri < pendingRight.length; ri++) {
                pendingRight[ri].setAttribute('data-pca-diff', 'added');
                addBadge(pendingRight[ri], rightDoc, 'added');
                stats.added++;
                state.diffPairs.push({left: null, right: pendingRight[ri]});
            }
            pendingLeft = [];
            pendingRight = [];
        }

        while (a < m && b < n) {
            if (lSigs[a] === rSigs[b]) {
                flushPending();
                a++;
                b++;
            } else if (dp[a + 1][b] >= dp[a][b + 1]) {
                pendingLeft.push(leftNodes[a++]);
            } else {
                pendingRight.push(rightNodes[b++]);
            }
        }
        while (a < m) {
            pendingLeft.push(leftNodes[a++]);
        }
        while (b < n) {
            pendingRight.push(rightNodes[b++]);
        }
        flushPending();
    }

    function updateSummary(stats) {
        if (!summaryEl) {
            return;
        }
        var total = state.diffPairs.length;
        if (total === 0) {
            summaryEl.innerHTML = '<span class="pca-summary-pill pca-summary-pill--neutral">' +
                escapeHtml(t('noVisualChanges', 'No visual differences detected in rendered content')) +
                '</span>';
            if (prevBtn) { prevBtn.disabled = true; }
            if (nextBtn) { nextBtn.disabled = true; }
            return;
        }

        var parts = [];
        if (stats.changed > 0) {
            parts.push('<span class="pca-summary-pill pca-summary-pill--changed">' + stats.changed + ' ' + escapeHtml(t('changedLower', 'changed')) + '</span>');
        }
        if (stats.added > 0) {
            parts.push('<span class="pca-summary-pill pca-summary-pill--added">' + stats.added + ' ' + escapeHtml(t('addedLower', 'added')) + '</span>');
        }
        if (stats.removed > 0) {
            parts.push('<span class="pca-summary-pill pca-summary-pill--removed">' + stats.removed + ' ' + escapeHtml(t('removedLower', 'removed')) + '</span>');
        }
        if (stats.images > 0) {
            parts.push('<span class="pca-summary-pill pca-summary-pill--image">' + stats.images + ' ' + escapeHtml(t('imagesLower', 'image(s)')) + '</span>');
        }
        summaryEl.innerHTML = parts.join(' ');
        if (prevBtn) { prevBtn.disabled = false; }
        if (nextBtn) { nextBtn.disabled = false; }
    }

    function runVisualDiff() {
        var leftDoc, rightDoc, leftWin, rightWin;
        try {
            leftWin = leftFrame.contentWindow;
            rightWin = rightFrame.contentWindow;
            leftDoc = leftWin.document;
            rightDoc = rightWin.document;
        } catch (e) {
            if (summaryEl) {
                summaryEl.textContent = t('crossOriginError', 'Unable to inspect preview frames.');
            }
            return;
        }

        var leftRoot = leftDoc.getElementById('pca-preview-root');
        var rightRoot = rightDoc.getElementById('pca-preview-root');
        if (!leftRoot || !rightRoot || leftRoot.getAttribute('data-pca-error') === '1' || rightRoot.getAttribute('data-pca-error') === '1') {
            if (summaryEl) {
                var errSide = (!leftRoot || (leftRoot && leftRoot.getAttribute('data-pca-error') === '1')) ? t('currentSide', 'Current version') : t('proposedSide', 'Proposed version');
                summaryEl.innerHTML = '<span class="pca-summary-pill pca-summary-pill--removed">' +
                    escapeHtml(t('previewError', 'Preview failed to render') + ' (' + errSide + ')') +
                    '</span>';
            }
            if (prevBtn) { prevBtn.disabled = true; }
            if (nextBtn) { nextBtn.disabled = true; }
            return;
        }

        state.diffPairs = [];
        state.activeIndex = -1;
        var stats = {changed: 0, added: 0, removed: 0, images: 0};

        // Compare page title header when rendered.
        var lTitle = leftRoot.querySelector('[data-pca-role="page-title"]');
        var rTitle = rightRoot.querySelector('[data-pca-role="page-title"]');
        if (lTitle && rTitle) {
            compareElementPair(lTitle, rTitle, leftDoc, rightDoc, leftWin, rightWin, stats);
        }

        var usedElementor = compareElementorWidgets(leftRoot, rightRoot, leftDoc, rightDoc, leftWin, rightWin, stats);
        if (!usedElementor) {
            compareSemanticBlocks(leftRoot, rightRoot, leftDoc, rightDoc, leftWin, rightWin, stats);
        }

        applyHighlightToggle();
        updateSummary(stats);
        setupScrollSync(leftWin, rightWin);
    }

    function setupScrollSync(leftWin, rightWin) {
        function syncScroll(sourceWin, targetWin) {
            if (state.syncingScroll || (toggleSync && !toggleSync.checked)) {
                return;
            }
            state.syncingScroll = true;
            try {
                targetWin.scrollTo(sourceWin.scrollX, sourceWin.scrollY);
            } catch (e) {
                // Ignore scroll errors on unloaded frames.
            }
            window.requestAnimationFrame(function () {
                state.syncingScroll = false;
            });
        }

        leftWin.addEventListener('scroll', function () { syncScroll(leftWin, rightWin); }, {passive: true});
        rightWin.addEventListener('scroll', function () { syncScroll(rightWin, leftWin); }, {passive: true});
    }

    function applyHighlightToggle() {
        var enabled = !toggleHighlight || toggleHighlight.checked;
        [leftFrame, rightFrame].forEach(function (frame) {
            try {
                var body = frame.contentWindow && frame.contentWindow.document && frame.contentWindow.document.body;
                if (body) {
                    body.classList.toggle('pca-hl-enabled', enabled);
                }
            } catch (e) {
                // Ignore.
            }
        });
    }

    function clearFocusRings() {
        [leftFrame, rightFrame].forEach(function (frame) {
            try {
                var doc = frame.contentWindow.document;
                var focused = doc.querySelectorAll('.pca-hl-focus');
                for (var i = 0; i < focused.length; i++) {
                    focused[i].classList.remove('pca-hl-focus');
                }
            } catch (e) {
                // Ignore.
            }
        });
    }

    function jumpToChange(delta) {
        if (!state.diffPairs.length) {
            return;
        }
        state.activeIndex = (state.activeIndex + delta + state.diffPairs.length) % state.diffPairs.length;
        var pair = state.diffPairs[state.activeIndex];
        clearFocusRings();

        state.syncingScroll = true;
        if (pair.left) {
            pair.left.classList.add('pca-hl-focus');
            pair.left.scrollIntoView({behavior: 'smooth', block: 'center'});
        }
        if (pair.right) {
            pair.right.classList.add('pca-hl-focus');
            pair.right.scrollIntoView({behavior: 'smooth', block: 'center'});
        }
        window.setTimeout(function () {
            state.syncingScroll = false;
        }, 450);
    }

    function onFrameLoad(side) {
        if (side === 'left') {
            state.leftLoaded = true;
        } else {
            state.rightLoaded = true;
        }
        if (state.leftLoaded && state.rightLoaded) {
            window.setTimeout(runVisualDiff, 200);
        }
    }

    leftFrame.addEventListener('load', function () { onFrameLoad('left'); });
    rightFrame.addEventListener('load', function () { onFrameLoad('right'); });

    // Handle frames that may already be cached/loaded.
    if (leftFrame.contentDocument && leftFrame.contentDocument.readyState === 'complete' && leftFrame.getAttribute('src')) {
        onFrameLoad('left');
    }
    if (rightFrame.contentDocument && rightFrame.contentDocument.readyState === 'complete' && rightFrame.getAttribute('src')) {
        onFrameLoad('right');
    }

    if (toggleHighlight) {
        toggleHighlight.addEventListener('change', applyHighlightToggle);
    }
    if (prevBtn) {
        prevBtn.addEventListener('click', function () { jumpToChange(-1); });
    }
    if (nextBtn) {
        nextBtn.addEventListener('click', function () { jumpToChange(1); });
    }

    for (var i = 0; i < viewportBtns.length; i++) {
        viewportBtns[i].addEventListener('click', function () {
            var mode = this.getAttribute('data-pca-viewport');
            for (var j = 0; j < viewportBtns.length; j++) {
                viewportBtns[j].classList.toggle('button-primary', viewportBtns[j] === this);
            }
            if (gridEl) {
                gridEl.setAttribute('data-pca-viewport', mode);
            }
        });
    }
})(window, document);
