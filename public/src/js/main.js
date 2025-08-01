fetch("./componant/header.html")
.then(Response=>Response.text())
.then(html=>{
    document.getElementById('header').innerHTML=html;
})

fetch("./componant/footer.html")
.then(Response=>Response.text())
.then(html=>{
    document.getElementById('footer').innerHTML=html;
})

// Back to Top Button
const backToTopBtn = document.getElementById('backToTop');

window.addEventListener('scroll', () => {
    if (window.pageYOffset > 300) {
        backToTopBtn.style.display = 'flex';
    } else {
        backToTopBtn.style.display = 'none';
    }
});

backToTopBtn.addEventListener('click', () => {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});

// Newsletter Form Submission
const newsletterForm = document.getElementById('newsletterForm');

newsletterForm.addEventListener('submit', (e) => {
    e.preventDefault();
    
    // Get form values
    const name = newsletterForm.elements[0].value;
    const email = newsletterForm.elements[1].value;
    
    // Here you would typically send this data to a server
    console.log('Subscribed:', { name, email });
    
    // Show success message
    alert(`شكراً ${name}! تم اشتراكك بنجاح.`);
    
    // Reset form
    newsletterForm.reset();
});

// Animation for social icons
const socialIcons = document.querySelectorAll('.footer-social a');

socialIcons.forEach(icon => {
    icon.addEventListener('mouseenter', () => {
        icon.querySelector('i').style.transform = 'scale(1.2)';
    });
    
    icon.addEventListener('mouseleave', () => {
        icon.querySelector('i').style.transform = 'scale(1)';
    });
});




 src="/src/js/aos.js"
 src="src/js/swiper-bundle.min.js"
 src="src/js/swiper-element-bundle.min.js"
  


AOS.init();


