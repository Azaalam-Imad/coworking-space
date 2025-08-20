import './bootstrap';
import '@fortawesome/fontawesome-free/css/all.min.css';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();



const openPrice = document.getElementById('openPrice');
const privatePrice = document.getElementById('privatePrice');
const meetingPrice = document.getElementById('meetingPrice');

const hourBtn = document.getElementById('hourBtn');
const dayBtn = document.getElementById('dayBtn');
const monthBtn = document.getElementById('monthBtn');

const buttons = [hourBtn, dayBtn, monthBtn];

function activateButton(activeBtn, prices) {
    buttons.forEach(btn => {
        if (btn === activeBtn) {
            btn.classList.add('bg-[#f59e0b]', 'text-[#2a1f1f]');
            btn.classList.remove('text-[#fbbf24]');
        } else {
            btn.classList.remove('bg-[#f59e0b]', 'text-[#2a1f1f]');
            btn.classList.add('text-[#fbbf24]');
        }
    });

    openPrice.textContent = prices[0];
    privatePrice.textContent = prices[1];
    meetingPrice.textContent = prices[2];
}

hourBtn.addEventListener('click', () => {
    activateButton(hourBtn, ['5€/heure', '15€/heure', '25€/heure']);
});

dayBtn.addEventListener('click', () => {
    activateButton(dayBtn, ['35€/jour', '120€/jour', '200€/jour']);
});

monthBtn.addEventListener('click', () => {
    activateButton(monthBtn, ['800€/mois', '1500€/mois', '2500€/mois']);
});
