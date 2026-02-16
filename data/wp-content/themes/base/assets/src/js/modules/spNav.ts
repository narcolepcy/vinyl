// SPナビゲーション トグル
export function initSpNav(): void {
  const spNavBtn = document.querySelector('.btn_sp_navi_wrap');
  const body = document.body;

  if (spNavBtn) {
    spNavBtn.addEventListener('click', () => {
      body.classList.toggle('sp-nav-active');
    });
  }

  // SPナビ内のリンクをクリックしたらメニューを閉じる
  const spNavLinks = document.querySelectorAll('.p-spNav__item a');
  spNavLinks.forEach((link) => {
    link.addEventListener('click', () => {
      body.classList.remove('sp-nav-active');
    });
  });
}
