(function () {
    const tabs = Array.from(document.querySelectorAll('.tab'));
    const folders = Array.from(document.querySelectorAll('.folder'));
    if (!tabs.length) return;
 
    document.documentElement.classList.add('js');

    function open(index) {
        tabs.forEach((tab, i) => {
            const active = i === index;
            tab.setAttribute('aria-selected', active);
            tab.tabIndex = active ? 0 : -1;
            folders[i].hidden = !active;
        });
    }

    tabs.forEach((tab, i) => {
        tab.addEventListener('click', () => {
            open(i);
            history.replaceState(null, '', '#' + folders[i].id);
        });

        tab.addEventListener('keydown', (event) => {
            const step = { ArrowRight: 1, ArrowLeft: -1 }[event.key];
            if (!step) return;
            const next = (i + step + tabs.length) % tabs.length;
            tabs[next].focus();
            tabs[next].click();
        });
    });

    function openFromAddress() {
        const found = folders.findIndex((f) => '#' + f.id === location.hash);
        open(found === -1 ? 0 : found);
        if (found !== -1) document.getElementById('projects').scrollIntoView();
    }
    window.addEventListener('hashchange', openFromAddress);
    openFromAddress();
})();
