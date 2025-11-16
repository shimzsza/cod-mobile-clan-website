// This file contains the main JavaScript logic for the website, including event listeners and DOM manipulation.

document.addEventListener('DOMContentLoaded', () => {
    // Initialize event listeners and other functionalities here

    // Example: Navigation links
    const navLinks = document.querySelectorAll('nav a');
    navLinks.forEach(link => {
        link.addEventListener('click', (event) => {
            event.preventDefault();
            const targetPage = link.getAttribute('href');
            loadPage(targetPage);
        });
    });

    // Function to load pages dynamically
    function loadPage(page) {
        const contentDiv = document.getElementById('content');
        fetch(page)
            .then(response => response.text())
            .then(data => {
                contentDiv.innerHTML = data;
            })
            .catch(error => console.error('Error loading page:', error));
    }
});