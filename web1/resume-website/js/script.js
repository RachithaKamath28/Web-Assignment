// Smooth fade-in animation when scrolling
window.addEventListener("scroll", () => {
    const sections = document.querySelectorAll(".fade-section");
    const triggerBottom = window.innerHeight * 0.8;

    sections.forEach(section => {
        const sectionTop = section.getBoundingClientRect().top;
        if (sectionTop < triggerBottom) {
            section.classList.add("visible");
        }
    });
});

// Simple welcome message
window.onload = () => {
    console.log("✨ Resume Website Loaded Successfully!");
};
