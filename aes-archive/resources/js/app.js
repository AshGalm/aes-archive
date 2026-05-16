import './bootstrap';

document.querySelectorAll('.js-flash').forEach((element) => {
    window.setTimeout(() => {
        element.style.transition = 'opacity .4s ease, transform .4s ease';
        element.style.opacity = '0';
        element.style.transform = 'translateY(-6px)';
    }, 4200);
});
