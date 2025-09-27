let body = document.body;
let dark = document.getElementById("dark");
let light = document.getElementById("light");

body.classList.add("light");

dark.addEventListener("click", () => {
  body.classList.remove("light");
  body.classList.add("dark");
});

light.addEventListener("click", () => {
  body.classList.remove("dark");
  body.classList.add("light");
});
