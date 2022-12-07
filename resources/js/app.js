// import './bootstrap';

import Alpine from 'alpinejs';
import persist from '@alpinejs/persist';
import focus from '@alpinejs/focus';
import mask from '@alpinejs/mask';
import intersect from '@alpinejs/intersect';
import flatpickr from 'flatpickr';

window.flatpickr = flatpickr;
window.Alpine = Alpine;

Alpine.plugin(mask);
Alpine.plugin(focus);
Alpine.plugin(persist);
Alpine.plugin(intersect)
Alpine.start();

const toggle = (v = false) => self.spinner.classList.toggle('hidden', !v)
addEventListener('click', (e) => {
    e.ctrlKey || e.shiftKey || e.altKey || e.target.hasAttribute('spin') && toggle(true)
})
