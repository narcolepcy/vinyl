// 使用するscssをここで読み込んでおく
import 'scss/basis.scss';
import 'scss/pages/home.scss';

// モジュール
import { initSpNav } from './modules/spNav';
import { initFvSlider } from './modules/fvSlider';

// 初期化
document.addEventListener('DOMContentLoaded', () => {
  initSpNav();
  initFvSlider();
});
