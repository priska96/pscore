(function ($, window, document) {
    'use strict';

    var config = window.PSCORE_CONTENT_APPROVAL || {};
    var reason = '';
    var pendingResume = null;
    var allowNextClick = false;
    var modalOpen = false;
    var elementorHooksRegistered = false;
    var fetchPatched = false;
    var apiFetchPatched = false;
    var toastTimer = null;

    var PUBLISH_SELECTORS = [
        '#publish',
        '#elementor-panel-saver-button-publish',
        '.editor-post-publish-button',
        '.editor-post-publish-button__button',
        '[data-testid="publish-button"]',
        '.elementor-editor-publish'
    ];

    function getFieldReason() {
        var $field = $('#pscore-approval-reason');
        if ($field.length) {
            var val = $.trim($field.val() || '');
            if (val) {
                reason = val;
            }
        }
        return $.trim(reason || '');
    }

    function setReason(value) {
        reason = $.trim(value || '');

        var $field = $('#pscore-approval-reason');
        if ($field.length) {
            $field.val(reason);
        }

        if (config.isBlockEditor && window.wp && wp.data && wp.data.dispatch && wp.data.dispatch('core/editor')) {
            try {
                var meta = {};
                meta[config.reasonKey] = reason;
                wp.data.dispatch('core/editor').editPost({meta: meta});
            } catch (e) {
                // Ignore if block editor store is not ready.
            }
        }
    }

    function resetReason() {
        setReason('');
    }

    function getCurrentPostStatus() {
        if (window.elementor && elementor.settings && elementor.settings.page && elementor.settings.page.model) {
            var modelStatus = elementor.settings.page.model.get('post_status');
            if (modelStatus) {
                return String(modelStatus);
            }
        }

        if (window.elementor && elementor.config && elementor.config.document && elementor.config.document.status) {
            var statusObj = elementor.config.document.status;
            if (typeof statusObj === 'string') {
                return statusObj;
            }
            if (statusObj.value) {
                return String(statusObj.value);
            }
        }

        if (config.isBlockEditor && window.wp && wp.data && wp.data.select && wp.data.select('core/editor')) {
            try {
                var editedStatus = wp.data.select('core/editor').getEditedPostAttribute('status');
                if (editedStatus) {
                    return String(editedStatus);
                }
            } catch (e) {
                // Fallback to localized status below.
            }
        }

        return String(config.postStatus || '');
    }

    function getCurrentPostTitle() {
        if (window.elementor && elementor.settings && elementor.settings.page && elementor.settings.page.model) {
            var elTitle = elementor.settings.page.model.get('post_title');
            if (elTitle) {
                return String(elTitle);
            }
        }

        if (config.isBlockEditor && window.wp && wp.data && wp.data.select && wp.data.select('core/editor')) {
            try {
                var wpTitle = wp.data.select('core/editor').getEditedPostAttribute('title');
                if (wpTitle) {
                    return String(wpTitle);
                }
            } catch (e) {
                // Fallback to localized title below.
            }
        }

        var $classicTitle = $('#title');
        if ($classicTitle.length && $classicTitle.val()) {
            return String($classicTitle.val());
        }

        return String(config.postTitle || '');
    }

    function needsApprovalForStatus(targetStatus) {
        var current = getCurrentPostStatus();
        if (current === 'publish' || current === 'future') {
            return true;
        }
        return targetStatus === 'publish' || targetStatus === 'future';
    }

    function ensureToastContainer() {
        var el = document.getElementById('pca-toast-container');
        if (!el) {
            el = document.createElement('div');
            el.id = 'pca-toast-container';
            el.className = 'pca-toast-container';
            document.body.appendChild(el);
        }
        return el;
    }

    function showToast(message, type) {
        if (!message || !document.body) {
            return;
        }
        var container = ensureToastContainer();
        var toast = document.createElement('div');
        toast.className = 'pca-toast pca-toast--' + (type || 'success');
        toast.setAttribute('role', 'status');
        toast.textContent = message;
        container.innerHTML = '';
        container.appendChild(toast);

        if (toastTimer) {
            window.clearTimeout(toastTimer);
        }
        toastTimer = window.setTimeout(function () {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 7000);
    }

    function handleSubmissionHeader(headerValue) {
        if (!headerValue) {
            return;
        }
        resetReason();
        showToast(config.submittedMessage || 'Your changes were submitted for administrator approval. The published version remains unchanged.', 'success');
    }

    function createModalElement() {
        var overlay = document.createElement('div');
        overlay.id = 'pca-modal-overlay';
        overlay.className = 'pca-modal-overlay';
        overlay.setAttribute('role', 'dialog');
        overlay.setAttribute('aria-modal', 'true');
        overlay.setAttribute('aria-labelledby', 'pca-modal-title');

        var dialog = document.createElement('div');
        dialog.className = 'pca-modal';

        var heading = document.createElement('h2');
        heading.id = 'pca-modal-title';
        heading.className = 'pca-modal__title';
        heading.textContent = config.submitForReview || 'Submit changes for approval';

        var intro = document.createElement('p');
        intro.className = 'pca-modal__intro';
        intro.textContent = config.modalIntro || 'Your changes will be reviewed by an administrator before they are published.';

        var targetBox = document.createElement('div');
        targetBox.className = 'pca-modal__target';

        var targetLabel = document.createElement('span');
        targetLabel.className = 'pca-modal__target-label';
        targetLabel.textContent = config.contentLabel || 'Content';

        var targetValue = document.createElement('strong');
        targetValue.className = 'pca-modal__target-value';
        targetValue.textContent = getCurrentPostTitle() || config.untitledLabel || 'Untitled';

        targetBox.appendChild(targetLabel);
        targetBox.appendChild(targetValue);

        var label = document.createElement('label');
        label.setAttribute('for', 'pca-modal-reason-input');
        label.className = 'pca-modal__label';
        label.textContent = (config.fieldLabel || 'What did you change and why?') + ' *';

        var textarea = document.createElement('textarea');
        textarea.id = 'pca-modal-reason-input';
        textarea.className = 'pca-modal__textarea';
        textarea.rows = 4;
        textarea.required = true;
        textarea.placeholder = config.placeholder || 'Describe what you changed and why...';
        textarea.value = getFieldReason();

        var error = document.createElement('p');
        error.className = 'pca-modal__error';
        error.setAttribute('role', 'alert');
        error.hidden = true;
        error.textContent = config.reasonRequired || 'Please explain what you changed and why.';

        var help = document.createElement('p');
        help.className = 'pca-modal__help';
        help.textContent = config.panelHelp || 'The current published version will remain unchanged until your changes are approved.';

        var actions = document.createElement('div');
        actions.className = 'pca-modal__actions';

        var cancelBtn = document.createElement('button');
        cancelBtn.type = 'button';
        cancelBtn.className = 'pca-modal__btn pca-modal__btn--cancel';
        cancelBtn.textContent = config.cancelLabel || 'Cancel';

        var submitBtn = document.createElement('button');
        submitBtn.type = 'button';
        submitBtn.className = 'pca-modal__btn pca-modal__btn--submit';
        submitBtn.textContent = config.submitButtonLabel || 'Submit for approval';

        actions.appendChild(cancelBtn);
        actions.appendChild(submitBtn);

        dialog.appendChild(heading);
        dialog.appendChild(intro);
        dialog.appendChild(targetBox);
        dialog.appendChild(label);
        dialog.appendChild(textarea);
        dialog.appendChild(error);
        dialog.appendChild(help);
        dialog.appendChild(actions);
        overlay.appendChild(dialog);

        function closeModal() {
            modalOpen = false;
            pendingResume = null;
            document.removeEventListener('keydown', onKeyDown, true);
            if (overlay.parentNode) {
                overlay.parentNode.removeChild(overlay);
            }
        }

        function confirmModal() {
            var val = $.trim(textarea.value || '');
            if (!val) {
                error.hidden = false;
                textarea.focus();
                return;
            }
            error.hidden = true;
            setReason(val);
            var callback = pendingResume;
            modalOpen = false;
            pendingResume = null;
            document.removeEventListener('keydown', onKeyDown, true);
            if (overlay.parentNode) {
                overlay.parentNode.removeChild(overlay);
            }
            if (typeof callback === 'function') {
                callback(val);
            }
        }

        function onKeyDown(event) {
            if (event.key === 'Escape') {
                event.preventDefault();
                closeModal();
            } else if ((event.metaKey || event.ctrlKey) && event.key === 'Enter') {
                event.preventDefault();
                confirmModal();
            }
        }

        cancelBtn.addEventListener('click', closeModal);
        submitBtn.addEventListener('click', confirmModal);
        overlay.addEventListener('click', function (event) {
            if (event.target === overlay) {
                closeModal();
            }
        });
        textarea.addEventListener('input', function () {
            if ($.trim(textarea.value || '')) {
                error.hidden = true;
            }
        });
        document.addEventListener('keydown', onKeyDown, true);

        return overlay;
    }

    function openApprovalModal(onConfirm) {
        if (modalOpen) {
            return;
        }
        modalOpen = true;
        pendingResume = onConfirm;
        var modal = createModalElement();
        document.body.appendChild(modal);
        var input = document.getElementById('pca-modal-reason-input');
        if (input) {
            window.setTimeout(function () {
                input.focus();
            }, 20);
        }
    }

    function matchesPublishButton(target) {
        if (!target || !target.closest) {
            return null;
        }

        for (var i = 0; i < PUBLISH_SELECTORS.length; i++) {
            var matched = target.closest(PUBLISH_SELECTORS[i]);
            if (matched && !matched.disabled) {
                return matched;
            }
        }

        // Elementor 3.24+ / 4.x Editor V2 Top Bar (React / MUI buttons without legacy IDs).
        var topBarBtn = target.closest('#elementor-editor-wrapper-v2 button, [class*="elementor-top-bar"] button, header button');
        if (topBarBtn && !topBarBtn.disabled) {
            if (topBarBtn.getAttribute('aria-haspopup') === 'true' || topBarBtn.getAttribute('aria-haspopup') === 'menu') {
                return null;
            }
            var labelText = $.trim((topBarBtn.textContent || '') + ' ' + (topBarBtn.getAttribute('aria-label') || '')).toLowerCase();
            var isPublishAction = /\b(publish|update|veröffentlichen|aktualisieren|공개|업데이트|발행)\b/.test(labelText);
            var isExcluded = /\b(save draft|draft|preview|settings|history|options|cancel|close|entwurf|vorschau)\b/.test(labelText);
            if (isPublishAction && !isExcluded) {
                return topBarBtn;
            }
        }

        return null;
    }

    function registerCaptureClickListener() {
        document.addEventListener('click', function (event) {
            if (allowNextClick) {
                allowNextClick = false;
                return;
            }

            var btn = matchesPublishButton(event.target);
            if (!btn) {
                return;
            }

            var isGutenbergPrePublish = btn.classList && btn.classList.contains('editor-post-publish-panel__toggle');
            if (isGutenbergPrePublish) {
                return;
            }

            var isElementorLegacy = btn.id === 'elementor-panel-saver-button-publish';
            var isElementorTopBar = !!(btn.closest && (btn.closest('#elementor-editor-wrapper-v2') || btn.closest('[class*="elementor-top-bar"]')));
            var targetStatus = (isElementorLegacy || isElementorTopBar || btn.id === 'publish') ? 'publish' : getCurrentPostStatus();

            if (!needsApprovalForStatus(targetStatus)) {
                return;
            }

            if (getFieldReason()) {
                return;
            }

            event.preventDefault();
            event.stopPropagation();
            if (typeof event.stopImmediatePropagation === 'function') {
                event.stopImmediatePropagation();
            }

            openApprovalModal(function () {
                allowNextClick = true;
                btn.click();
            });
        }, true);
    }

    function extractElementorTargetStatus(commandName, args) {
        if (commandName === 'document/save/publish') {
            return 'publish';
        }
        if (commandName === 'document/save/update') {
            return 'publish';
        }
        if (args && args.status) {
            return String(args.status);
        }
        if (commandName === 'document/save/draft') {
            return 'draft';
        }
        return getCurrentPostStatus();
    }

    function registerElementorHooks() {
        if (elementorHooksRegistered) {
            return true;
        }
        if (!window.$e || !window.$e.hooks || !window.$e.modules || !window.$e.commands) {
            return false;
        }

        var BaseHook = (window.$e.modules.hookData && window.$e.modules.hookData.Dependency)
            ? window.$e.modules.hookData.Dependency
            : (window.$e.modules.hookUI && window.$e.modules.hookUI.Before ? window.$e.modules.hookUI.Before : null);

        if (!BaseHook) {
            return false;
        }

        var commands = [
            'document/save/save',
            'document/save/publish',
            'document/save/update'
        ];

        commands.forEach(function (commandName) {
            var HookClass = class extends BaseHook {
                getCommand() {
                    return commandName;
                }

                getId() {
                    return 'pscore-content-approval-' + commandName.replace(/\//g, '-');
                }

                getConditions(args) {
                    var status = extractElementorTargetStatus(commandName, args);
                    if (status === 'autosave' || status === 'draft') {
                        return false;
                    }
                    if (args && args.force && status === 'autosave') {
                        return false;
                    }
                    return needsApprovalForStatus(status);
                }

                apply(args) {
                    var currentReason = getFieldReason();
                    if (currentReason) {
                        return true;
                    }

                    openApprovalModal(function () {
                        try {
                            window.$e.commands.run(commandName, args || {});
                        } catch (err) {
                            showToast(err && err.message ? err.message : 'Unable to submit changes.', 'error');
                        }
                    });

                    return false;
                }
            };

            try {
                if (window.$e.modules.hookData && BaseHook === window.$e.modules.hookData.Dependency) {
                    window.$e.hooks.registerDataDependency(new HookClass());
                } else {
                    window.$e.hooks.registerUIBefore(new HookClass());
                }
            } catch (err) {
                try {
                    window.$e.hooks.register('data/dependency', new HookClass());
                } catch (ignored) {
                    // Fallback capture click listener still protects the button.
                }
            }
        });

        elementorHooksRegistered = true;
        return true;
    }

    function patchAjaxPrefilter() {
        $.ajaxPrefilter(function (options, originalOptions, jqXHR) {
            var url = String(options.url || '');
            var isAjaxSave = url.indexOf('admin-ajax.php') !== -1;
            var isRestSave = url.indexOf('/wp/v2/') !== -1 || url.indexOf('rest_route=') !== -1;

            if (!isAjaxSave && !isRestSave) {
                return;
            }

            var currentReason = getFieldReason();
            if (currentReason) {
                var encodedReason = encodeURIComponent(currentReason);
                options.headers = options.headers || {};
                options.headers['X-PSCORE-Approval-Reason'] = encodedReason;

                var data = (typeof options.data !== 'undefined') ? options.data : originalOptions.data;
                if (typeof FormData !== 'undefined' && data instanceof FormData) {
                    data.set(config.reasonKey, currentReason);
                    options.data = data;
                } else if (typeof data === 'string') {
                    var keyEq = encodeURIComponent(config.reasonKey) + '=';
                    if (data.indexOf(keyEq) === -1) {
                        options.data = data + (data ? '&' : '') + keyEq + encodedReason;
                    }
                } else if (data && typeof data === 'object') {
                    data[config.reasonKey] = currentReason;
                    options.data = data;
                }
            }

            if (jqXHR && typeof jqXHR.done === 'function') {
                jqXHR.done(function () {
                    var submitted = jqXHR.getResponseHeader && jqXHR.getResponseHeader('X-PSCORE-Approval-Submitted');
                    if (submitted) {
                        handleSubmissionHeader(submitted);
                    }
                });
            }
        });
    }

    function patchFetch() {
        if (fetchPatched || typeof window.fetch !== 'function') {
            return;
        }
        fetchPatched = true;

        var originalFetch = window.fetch.bind(window);
        window.fetch = function (input, init) {
            var url = typeof input === 'string' ? input : (input && input.url ? input.url : '');
            var isTarget = url.indexOf('admin-ajax.php') !== -1 || url.indexOf('/wp/v2/') !== -1 || url.indexOf('rest_route=') !== -1;

            if (isTarget) {
                var currentReason = getFieldReason();
                init = init ? Object.assign({}, init) : {};
                if (currentReason) {
                    var headers = new Headers(init.headers || (typeof input !== 'string' && input.headers ? input.headers : undefined));
                    if (!headers.has('X-PSCORE-Approval-Reason')) {
                        headers.set('X-PSCORE-Approval-Reason', encodeURIComponent(currentReason));
                    }
                    init.headers = headers;

                    if (typeof FormData !== 'undefined' && init.body instanceof FormData) {
                        init.body.set(config.reasonKey, currentReason);
                    }
                }
            }

            return originalFetch(input, init).then(function (response) {
                if (isTarget && response && response.headers) {
                    var submitted = response.headers.get('X-PSCORE-Approval-Submitted');
                    if (submitted) {
                        handleSubmissionHeader(submitted);
                    }
                }
                return response;
            });
        };
    }

    function patchWpApiFetch() {
        if (apiFetchPatched || !window.wp || !wp.apiFetch || typeof wp.apiFetch.use !== 'function') {
            return;
        }
        apiFetchPatched = true;

        wp.apiFetch.use(function (options, next) {
            var currentReason = getFieldReason();
            if (currentReason && options && options.method && String(options.method).toUpperCase() !== 'GET') {
                options.headers = Object.assign({}, options.headers || {}, {
                    'X-PSCORE-Approval-Reason': encodeURIComponent(currentReason)
                });
                if (options.data && typeof options.data === 'object') {
                    options.data.meta = Object.assign({}, options.data.meta || {});
                    options.data.meta[config.reasonKey] = currentReason;
                }
            }
            return next(options);
        });
    }

    function watchElementorInitialization() {
        if (registerElementorHooks()) {
            return;
        }

        $(window).on('elementor/init elementor:init', function () {
            registerElementorHooks();
        });

        var attempts = 0;
        var interval = window.setInterval(function () {
            attempts += 1;
            if (registerElementorHooks() || attempts >= 40) {
                window.clearInterval(interval);
            }
        }, 250);
    }

    function registerGutenbergPanel() {
        if (!window.wp || !wp.plugins || !wp.editPost || !wp.components || !wp.data || !wp.element || !config.isBlockEditor) {
            return;
        }

        var el = wp.element.createElement;
        var Panel = wp.editPost.PluginDocumentSettingPanel || (wp.editor && wp.editor.PluginDocumentSettingPanel);
        if (!Panel) {
            return;
        }

        function ApprovalPanel() {
            var meta = wp.data.useSelect(function (select) {
                return select('core/editor').getEditedPostAttribute('meta') || {};
            }, []);
            var dispatch = wp.data.useDispatch('core/editor');
            var current = meta[config.reasonKey] || '';

            return el(
                Panel,
                {name: 'pscore-content-approval', title: config.submitForReview, className: 'pca-gutenberg-panel'},
                el(wp.components.TextareaControl, {
                    label: config.fieldLabel,
                    help: config.panelHelp,
                    value: current,
                    required: true,
                    onChange: function (value) {
                        reason = value;
                        var nextMeta = {};
                        nextMeta[config.reasonKey] = value;
                        dispatch.editPost({meta: nextMeta});
                    }
                })
            );
        }

        wp.plugins.registerPlugin('pscore-content-approval', {
            render: ApprovalPanel,
            icon: 'shield'
        });
    }

    patchAjaxPrefilter();
    patchFetch();
    patchWpApiFetch();
    registerCaptureClickListener();
    watchElementorInitialization();
    registerGutenbergPanel();
})(jQuery, window, document);
