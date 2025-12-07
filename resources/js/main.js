const burgerBtn = document.getElementById('burger-btn');
const mobileNav = document.getElementById('mobile-nav');
const closeBtn = document.getElementById('close-btn');

burgerBtn.addEventListener('click', () => {
    mobileNav.classList.remove('hidden');
});
closeBtn.addEventListener('click', () => {
    mobileNav.classList.add('hidden');
});


