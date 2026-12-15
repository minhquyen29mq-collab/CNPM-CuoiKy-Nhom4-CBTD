(() => {
    const sidebar = document.getElementById('sidebar');
    const button = document.getElementById('menu-toggle');
    const links = document.getElementById('menu-links');
    if (!sidebar || !button || !links) return;

    const mobile = window.matchMedia('(max-width: 840px)');
    const setOpen = (open) => {
        links.hidden = mobile.matches && !open;
        button.setAttribute('aria-expanded', String(!links.hidden));
    };
    const adapt = () => {
        if (!mobile.matches && document.activeElement === button) {
            sidebar.querySelector('.sidebar-brand').focus();
        }
        button.hidden = !mobile.matches;
        if (mobile.matches && links.contains(document.activeElement)) button.focus();
        setOpen(false);
    };
    button.addEventListener('click', () => setOpen(links.hidden));
    sidebar.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && mobile.matches && !links.hidden) {
            setOpen(false);
            button.focus();
        }
    });
    mobile.addEventListener('change', adapt);
    adapt();
})();
