(function () {
    'use strict';

    function apply(value) {
        var nodes = document.querySelectorAll('input[name]');
        for (var i = 0; i < nodes.length; i++) {
            var el = nodes[i];
            var wrap = el.closest ? (el.closest('p') || el) : el;
            wrap.style.display = el.name.indexOf(value) !== -1 ? '' : 'none';
        }
    }

    function init() {
        var sel = document.querySelector('select[name="type_val"]');
        if (!sel) return;
        apply(sel.value);
        sel.addEventListener('change', function (e) { apply(e.target.value); });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
