const body = document.body;
let theme = localStorage.getItem('theme');

if (!theme) {
    theme = 'dark';
    localStorage.setItem('theme', 'dark');
}

document.documentElement.setAttribute('data-bs-theme', theme);
