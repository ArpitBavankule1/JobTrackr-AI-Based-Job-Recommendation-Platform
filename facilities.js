// Add interactivity if needed
document.querySelectorAll('.facility').forEach((facility) => {
    facility.addEventListener('click', () => {
        alert(`You clicked on ${facility.querySelector('h2').textContent}`);
    });
});
// Lightbox functionality
document.querySelectorAll('.facility-image img').forEach((image) => {
    image.addEventListener('click', () => {
        const lightbox = document.createElement('div');
        lightbox.style.position = 'fixed';
        lightbox.style.top = '0';
        lightbox.style.left = '0';
        lightbox.style.width = '100%';
        lightbox.style.height = '100%';
        lightbox.style.backgroundColor = 'rgba(0, 0, 0, 0.8)';
        lightbox.style.display = 'flex';
        lightbox.style.justifyContent = 'center';
        lightbox.style.alignItems = 'center';
        lightbox.style.zIndex = '1000';

        const enlargedImage = document.createElement('img');
        enlargedImage.src = image.src;
        enlargedImage.style.maxWidth = '90%';
        enlargedImage.style.maxHeight = '90%';
        enlargedImage.style.borderRadius = '10px';

        lightbox.appendChild(enlargedImage);
        document.body.appendChild(lightbox);

        lightbox.addEventListener('click', () => {
            document.body.removeChild(lightbox);
        });
    });
});