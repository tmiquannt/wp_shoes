(function () {
  const menuButton = document.querySelector('.pace-menu-toggle');
  const nav = document.querySelector('.pace-nav');
  const searchButton = document.querySelector('.pace-search-trigger');
  const searchPanel = document.querySelector('.pace-search-panel');

  if (menuButton && nav) {
    menuButton.addEventListener('click', function () {
      const open = nav.classList.toggle('is-open');
      menuButton.setAttribute('aria-expanded', String(open));
      document.body.classList.toggle('menu-open', open);
    });
  }

  if (searchButton && searchPanel) {
    searchButton.addEventListener('click', function () {
      const open = searchPanel.classList.toggle('is-open');
      searchPanel.hidden = !open;
      searchButton.setAttribute('aria-expanded', String(open));
      if (open) searchPanel.querySelector('input')?.focus();
    });
  }
}());
