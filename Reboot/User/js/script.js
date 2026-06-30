var app = (function () {
  let pages = Array.from(document.querySelectorAll('section[data-page]'));
  let links = Array.from(document.querySelectorAll('[data-role="link"]'));

  links.forEach(link => {
    link.addEventListener('click', function (e) {
      e.preventDefault();
      const targetId = this.getAttribute('href').replace('#', '');
      const targetPage = document.getElementById(targetId);

      if (targetPage) {
        pages.forEach(page => page.classList.remove('active'));
        targetPage.classList.add('active');
      } else {
        console.warn(`No page found with id: ${targetId}`);
      }
    });
  });

  function navigate(ev) {
    ev.preventDefault();
    let id = ev.currentTarget.href.split("#")[1];
    pages.forEach(page => {
      page.classList.toggle('active', page.id === id);
    });
    return false;
  }

  return {
    pages,
    links,
    navigate
  };
})();