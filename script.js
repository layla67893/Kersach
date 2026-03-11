document.getElementById("orderBtn").addEventListener("click", function () {
  alert("Форма заказа пока не реализована.");
});

// Пример: логика кнопки "Начать сейчас"
document.querySelector('.btn-orange')?.addEventListener('click', () => {
  alert('Спасибо! Мы с вами свяжемся.');
});


document.addEventListener('DOMContentLoaded', () => {
  const elements = document.querySelectorAll('.fade-in');

  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
      }
    });
  });

  elements.forEach(el => observer.observe(el));
});

const searchInput = document.getElementById("searchInput");
const categoryFilter = document.getElementById("categoryFilter");
const products = document.querySelectorAll(".product");

function filterProducts() {
  const searchTerm = searchInput.value.toLowerCase();
  const selectedCategory = categoryFilter.value;

  products.forEach((product) => {
    const title = product.querySelector(".card-title").innerText.toLowerCase();
    const category = product.dataset.category;

    const matchesSearch = title.includes(searchTerm);
    const matchesCategory = selectedCategory === "Все" || selectedCategory === category;

    product.style.display = matchesSearch && matchesCategory ? "block" : "none";
  });
}

searchInput.addEventListener("input", filterProducts);
categoryFilter.addEventListener("change", filterProducts);

document.getElementById("testForm").addEventListener("submit", function (e) {
  e.preventDefault();
  if (this.checkValidity()) {
    alert("Тест отправлен! Проверьте почту.");
    this.reset();
  } else {
    this.classList.add("was-validated");
  }
});