// HERO BACKGROUND SLIDESHOW

const heroImages = [
  "images/foodsupport.jpg",
  "images/education.jpg",
  "images/medical.jpg",
  "images/disability.jpg"
];

let currentImage = 0;
const hero = document.querySelector(".hero");

function changeHeroImage() {
  hero.style.backgroundImage = `url(${heroImages[currentImage]})`;
  currentImage = (currentImage + 1) % heroImages.length;
}

// first image
changeHeroImage();

// change every 4 seconds
setInterval(changeHeroImage, 4000);
