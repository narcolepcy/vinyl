import Swiper from 'swiper';
import { A11y, Autoplay, EffectFade, Keyboard } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/effect-fade';

const AUTOPLAY_DELAY = 5000;
const TRANSITION_SPEED = 800;

/** FV のスライダーを初期化し、番号・進捗バー・タイトルを連動させる */
export function initFvSlider(): void {
  const root = document.querySelector<HTMLElement>('[data-fv]');
  const sliderEl = root?.querySelector<HTMLElement>('[data-fv-slider]');
  if (!root || !sliderEl) return;

  const titles = Array.from(sliderEl.querySelectorAll<HTMLElement>('.swiper-slide')).map(
    (slide) => slide.dataset.title ?? '',
  );
  if (titles.length === 0) return;

  const progressEl = root.querySelector<HTMLElement>('[data-fv-progress]');
  const currentEl = root.querySelector<HTMLElement>('[data-fv-current]');
  const titleEl = root.querySelector<HTMLElement>('[data-fv-title]');
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const updateUI = (index: number): void => {
    progressEl?.style.setProperty('--fv-index', String(index));
    if (currentEl) currentEl.textContent = String(index + 1).padStart(2, '0');
    if (titleEl) titleEl.textContent = titles[index] ?? '';
  };

  new Swiper(sliderEl, {
    modules: [EffectFade, Autoplay, A11y, Keyboard],
    effect: 'fade',
    fadeEffect: { crossFade: true },
    loop: titles.length > 1,
    speed: reduceMotion ? 0 : TRANSITION_SPEED,
    autoplay: reduceMotion || titles.length < 2 ? false : { delay: AUTOPLAY_DELAY, pauseOnMouseEnter: true },
    keyboard: { enabled: true, onlyInViewport: true },
    a11y: { enabled: true },
    on: {
      slideChange: (swiper) => updateUI(swiper.realIndex),
    },
  });
}
