console.log("Prince-Ecom est opérationnel !");
document.addEventListener("DOMContentLoaded", function () {
  const title = document.getElementById("typing-title");

  if (!title) return;

  const text = "Prince Ecom";
  let index = 0;
  let deleting = false;

  function typeWriter() {
    if (!deleting) {
      title.textContent = text.substring(0, index + 1);
      index++;

      if (index === text.length) {
        deleting = true;
        setTimeout(typeWriter, 1500);
        return;
      }

      setTimeout(typeWriter, 120);
    } else {
      title.textContent = text.substring(0, index - 1);
      index--;

      if (index === 0) {
        deleting = false;
        setTimeout(typeWriter, 500);
        return;
      }

      setTimeout(typeWriter, 60);
    }
  }

  typeWriter();
});

document.addEventListener("DOMContentLoaded", function () {
  const cursor = document.querySelector(".cursor-glow");

  if (!cursor) return;

  let mouseX = 0;
  let mouseY = 0;
  let cursorX = 0;
  let cursorY = 0;

  document.addEventListener("mousemove", function (event) {
    mouseX = event.clientX;
    mouseY = event.clientY;
  });

  function animateCursor() {
    cursorX += (mouseX - cursorX) * 0.15;
    cursorY += (mouseY - cursorY) * 0.15;

    cursor.style.left = cursorX + "px";
    cursor.style.top = cursorY + "px";

    requestAnimationFrame(animateCursor);
  }

  animateCursor();

  document.querySelectorAll("a, button").forEach(function (element) {
    element.addEventListener("mouseenter", function () {
      cursor.classList.add("active");
    });

    element.addEventListener("mouseleave", function () {
      cursor.classList.remove("active");
    });
  });
});

document.addEventListener("DOMContentLoaded", function () {
  const elements = document.querySelectorAll(".products h2, .product-card");

  elements.forEach(function (element) {
    element.classList.add("reveal");
  });

  const observer = new IntersectionObserver(
    function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add("visible");
          observer.unobserve(entry.target);
        }
      });
    },
    {
      threshold: 0.15,
    },
  );

  elements.forEach(function (element) {
    observer.observe(element);
  });
});

document.addEventListener("DOMContentLoaded", function () {
  const burger = document.getElementById("burger-menu");
  const nav = document.getElementById("main-nav");

  if (!burger || !nav) return;

  burger.addEventListener("click", function () {
    const isOpen = nav.classList.toggle("open");

    burger.classList.toggle("active", isOpen);

    burger.setAttribute("aria-expanded", isOpen);

    burger.setAttribute(
      "aria-label",
      isOpen ? "Fermer le menu" : "Ouvrir le menu",
    );
  });

  nav.querySelectorAll("a").forEach(function (link) {
    link.addEventListener("click", function () {
      nav.classList.remove("open");
      burger.classList.remove("active");
      burger.setAttribute("aria-expanded", "false");
      burger.setAttribute("aria-label", "Ouvrir le menu");
    });
  });
});
