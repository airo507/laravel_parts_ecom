function toggleFooter(section) {
    if (window.innerWidth >= 768) return; // на десктопе не открывать/закрывать
    document.querySelectorAll('footer ul').forEach(ul => {
        if (ul.id === `footer-${section}`) {
            ul.classList.toggle('hidden');
        } else {
            ul.classList.add('hidden'); // скрывать остальные (если нужен одиночный аккордеон)
        }
    });
}
// По умолчанию на мобильном все секции скрыты, на десктопе видны
document.addEventListener('DOMContentLoaded', () => {
    if (window.innerWidth < 768) {
        document.querySelectorAll('footer ul').forEach(ul => ul.classList.add('hidden'));
    } else {
        document.querySelectorAll('footer ul').forEach(ul => ul.classList.remove('hidden'));
    }
    window.addEventListener('resize', () => {
        if (window.innerWidth < 768) {
            document.querySelectorAll('footer ul').forEach(ul => ul.classList.add('hidden'));
        } else {
            document.querySelectorAll('footer ul').forEach(ul => ul.classList.remove('hidden'));
        }
    });
});

window.toggleFooter = toggleFooter;
