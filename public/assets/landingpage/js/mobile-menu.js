document.addEventListener("DOMContentLoaded", function () {
  const listItems = document.querySelectorAll(".list");
  const indicator = document.querySelector(".indicator");

  listItems.forEach((item) => {
    item.addEventListener("click", function () {
      listItems.forEach((li) => li.classList.remove("active"));
      this.classList.add("active");
      updateIndicator();
    });
  });

  function updateIndicator() {
    const activeItem = document.querySelector(".list.active");
    const activeIndex = activeItem.getAttribute("data-index");
    const activeItemOffset = activeItem.offsetLeft - 17;

    indicator.style.transform = `translateX(${activeItemOffset}px)`;
  }

  updateIndicator();
});
