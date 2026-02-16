// 使用するscssをここで読み込んでおく
import 'scss/basis.scss';
import 'scss/pages/home.scss';

// SPナビゲーション トグル
document.addEventListener('DOMContentLoaded', () => {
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
});
