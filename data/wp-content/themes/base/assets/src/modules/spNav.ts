const FOCUSABLE_SELECTOR = 'a[href], button:not([disabled])';

/** SP メニュー（data-sp-nav）をトグル・閉じるボタン・Esc・リンク押下で開閉する */
export function initSpNav(): void {
  const drawer = document.querySelector<HTMLElement>('[data-sp-nav]');
  const toggle = document.querySelector<HTMLButtonElement>('[data-sp-nav-toggle]');
  if (!drawer || !toggle) return;

  const root = document.documentElement;
  const closeButton = drawer.querySelector<HTMLButtonElement>('[data-sp-nav-close]');
  const desktopQuery = window.matchMedia('(min-width: 48rem)');

  const isOpen = (): boolean => drawer.hasAttribute('data-open');

  const open = (): void => {
    drawer.setAttribute('data-open', '');
    root.setAttribute('data-sp-nav-open', '');
    toggle.setAttribute('aria-expanded', 'true');
    closeButton?.focus();
  };

  const close = (restoreFocus: boolean): void => {
    if (!isOpen()) return;
    drawer.removeAttribute('data-open');
    root.removeAttribute('data-sp-nav-open');
    toggle.setAttribute('aria-expanded', 'false');
    if (restoreFocus) toggle.focus();
  };

  const trapFocus = (event: KeyboardEvent): void => {
    const focusables = Array.from(drawer.querySelectorAll<HTMLElement>(FOCUSABLE_SELECTOR));
    const first = focusables[0];
    const last = focusables[focusables.length - 1];
    if (!first || !last) return;

    if (event.shiftKey && document.activeElement === first) {
      event.preventDefault();
      last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
      event.preventDefault();
      first.focus();
    }
  };

  toggle.addEventListener('click', () => {
    if (isOpen()) close(true);
    else open();
  });

  closeButton?.addEventListener('click', () => close(true));

  drawer.querySelectorAll<HTMLAnchorElement>('[data-sp-nav-link]').forEach((link) => {
    link.addEventListener('click', () => close(false));
  });

  document.addEventListener('keydown', (event) => {
    if (!isOpen()) return;
    if (event.key === 'Escape') close(true);
    else if (event.key === 'Tab') trapFocus(event);
  });

  desktopQuery.addEventListener('change', (event) => {
    if (event.matches) close(false);
  });
}
