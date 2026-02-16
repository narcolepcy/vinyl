import Swiper from 'swiper';
import type { Swiper as SwiperType } from 'swiper';
import { EffectCards } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/effect-cards';

// FVスライダー初期化（Swiper cards）
export function initFvSlider(): void {
  const sliderEl = document.getElementById('fvSlider');
  if (!sliderEl) return;

  const scrollBar = document.querySelector<HTMLElement>('.p-fv__scroll-bar');
  const indicator = document.getElementById('fvIndicator');
  const currentEl = document.getElementById('fvCurrent');
  const authorEl = document.getElementById('fvAuthor');
  const totalSlides = 5; // スライド数を固定

  // スライドデータ
  const slideData = [
    'ヒズ・リトル・アンバー／ナツメカズキ',
    '作品タイトル2／作者名2',
    '作品タイトル3／作者名3',
    '作品タイトル4／作者名4',
    '作品タイトル5／作者名5',
  ];

  // UI更新関数
  function updateUI(index: number): void {
    // 現在のスライド番号を更新
    if (currentEl) {
      currentEl.textContent = String(index + 1).padStart(2, '0');
    }

    // インジケーターの位置を更新
    if (indicator && scrollBar) {
      const barHeight = scrollBar.offsetHeight;
      const indicatorHeight = barHeight / totalSlides;
      indicator.style.height = `${indicatorHeight}px`;
      indicator.style.top = `${index * indicatorHeight}px`;
      indicator.style.transition = 'top 0.6s ease';
    }

    // 作者名を更新
    if (authorEl && slideData[index]) {
      authorEl.style.opacity = '0';
      setTimeout(() => {
        authorEl.textContent = slideData[index];
        authorEl.style.opacity = '1';
      }, 150);
    }
  }

  // 初期設定
  if (indicator && scrollBar) {
    const barHeight = scrollBar.offsetHeight;
    indicator.style.height = `${barHeight / totalSlides}px`;
  }
  if (authorEl) {
    authorEl.style.transition = 'opacity 0.3s ease';
  }

  // Swiper初期化（loopなし、手動制御）
  const swiper = new Swiper(sliderEl, {
    modules: [EffectCards],
    effect: 'cards',
    grabCursor: true,
    cardsEffect: {
      slideShadows: false,
      perSlideRotate: 2,
      perSlideOffset: 10,
    },
    on: {
      slideChange: function (s: SwiperType) {
        updateUI(s.activeIndex);
      },
    },
  });

  // 手動で自動再生 (4秒ごと、1→2→3→4→5→1...)
  let currentIndex = 0;
  setInterval(() => {
    currentIndex = (currentIndex + 1) % totalSlides;
    swiper.slideTo(currentIndex, 600);
  }, 4000);
}
