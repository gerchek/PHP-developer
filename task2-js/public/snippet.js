(() => {
    const apply = (v) => document.querySelectorAll('input[name]').forEach((el) => {
        const w = el.closest('p') || el;
        w.style.display = el.name.includes(v) ? '' : 'none';
    });
    const sel = document.querySelector('select[name="type_val"]');
    if (!sel) return;
    apply(sel.value);
    sel.addEventListener('change', (e) => apply(e.target.value));
})();
