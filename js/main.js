<script>
/* ===============================
   SCROLL REVEAL ANIMATION
================================ */
const reveals = document.querySelectorAll(".reveal");

const revealOnScroll = () => {
  reveals.forEach(el => {
    const top = el.getBoundingClientRect().top;
    if (top < window.innerHeight - 100) {
      el.classList.add("active");
    }
  });
};

window.addEventListener("scroll", revealOnScroll);
revealOnScroll();

/* ===============================
   DARK / LIGHT MODE (ADVANCED)
================================ */
const toggle = document.getElementById("themeToggle");
const root = document.documentElement;

// Detect system preference
const prefersDark = window.matchMedia("(prefers-color-scheme: dark)").matches;

// Load saved theme OR system theme
const savedTheme = localStorage.getItem("theme");
const initialTheme = savedTheme || (prefersDark ? "dark" : "light");

root.setAttribute("data-theme", initialTheme);
toggle.checked = initialTheme === "light";

// Toggle theme
toggle.addEventListener("change", () => {
  const newTheme = toggle.checked ? "light" : "dark";
  root.setAttribute("data-theme", newTheme);
  localStorage.setItem("theme", newTheme);
});
</script>
