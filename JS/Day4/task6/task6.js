let images = [
  "imgs/services1.svg",
  "imgs/services2.svg",
  "imgs/services3.svg",
  "imgs/services4.svg",
];

let index = 0;
let slide = document.getElementById("slide");
let count;

document.getElementById("next").addEventListener("click", () => {
  index = (index + 1) % images.length;
  slide.src = images[index];
});

document.getElementById("prev").addEventListener("click", () => {
  index = (index - 1 + images.length) % images.length;
  slide.src = images[index];
});

document.getElementById("play").addEventListener("click", () => {
  count = setInterval(() => {
    index = (index + 1) % images.length;
    slide.src = images[index];
  }, 1000);
});

document.getElementById("stop").addEventListener("click", () => {
  clearInterval(count);
});
