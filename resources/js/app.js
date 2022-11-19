// import './bootstrap';

import Alpine from 'alpinejs';
import persist from '@alpinejs/persist';
import focus from '@alpinejs/focus';
import mask from '@alpinejs/mask';
import flatpickr from 'flatpickr';

window.flatpickr = flatpickr;
window.Alpine = Alpine;

Alpine.plugin(mask);
Alpine.plugin(focus);
Alpine.plugin(persist);
Alpine.start();

const toggle = (v = false, t = 100) =>
    setTimeout(() => self.spinner.classList.toggle('hidden', v), t);
addEventListener('DOMContentLoaded', () => toggle(true))
addEventListener('click', ({ target }) => target.hasAttribute('spin') && toggle())
