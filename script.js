const hamburgerButton = document.getElementById('hamburger-btn');
const navLinks = document.getElementById('nav-links'); 
const overlay = document.getElementById('overlay');
const sidebar = document.getElementById('sidebar');



hamburgerButton.addEventListener('click', () => {
    sidebar.classList.toggle('active');
    hamburgerButton.classList.toggle('active');
    overlay.classList.toggle('active');
});

overlay.addEventListener('click', () => {
    overlay.classList.remove('active')
    sidebar.classList.remove('active');
    hamburgerButton.classList.remove('active');
    document.body.style.overflow = 'auto'; // Re-enable scrolling
}
)




//company redirects
document.querySelectorAll('.sukhoi').forEach(link => {
    link.href="https://en.wikipedia.org/wiki/Sukhoi_Su-30";
});