(function (global) {
    'use strict';

    function initializeVersionPopovers(root, bootstrapApi) {
        if (!root || !bootstrapApi || typeof bootstrapApi.Popover !== 'function') {
            return 0;
        }

        var initialized = 0;
        var triggers = root.querySelectorAll('[data-version-popover]');

        Array.prototype.forEach.call(triggers, function (trigger) {
            if (trigger.getAttribute('data-version-popover-ready') === 'true') {
                return;
            }

            var contentId = trigger.getAttribute('data-version-content');
            var content = contentId ? root.getElementById(contentId) : null;

            if (!content) {
                return;
            }

            new bootstrapApi.Popover(trigger, {
                container: 'body',
                content: content.innerHTML,
                customClass: 'version-popover',
                html: true,
                placement: 'top',
                sanitize: true,
                title: trigger.getAttribute('data-version-title') || '',
                trigger: 'focus'
            });

            trigger.setAttribute('data-version-popover-ready', 'true');
            initialized += 1;
        });

        return initialized;
    }

    function initializeOnReady() {
        initializeVersionPopovers(global.document, global.bootstrap);
    }

    if (global.document) {
        if (global.document.readyState === 'loading') {
            global.document.addEventListener('DOMContentLoaded', initializeOnReady);
        } else {
            initializeOnReady();
        }
    }

    if (typeof module !== 'undefined' && module.exports) {
        module.exports = initializeVersionPopovers;
    }
}(typeof window !== 'undefined' ? window : this));
