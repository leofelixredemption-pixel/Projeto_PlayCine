const slider = document.querySelector(".container");
const firstCard = slider?.querySelector(".card");
const prev = document.querySelector(".prev");
const next = document.querySelector(".next");

if (slider && firstCard && prev && next){
    const styles = getComputedStyle(slider);
    const gap = parseFloat(styles.columnGap) ||0;
    const step = firstCard.getBoundingClientRect().width + gap;
     next.addEventListener("click", () => {
    slider.scrollBy({ left: step, behavior: "smooth" });
  });

  prev.addEventListener("click", () => {
    slider.scrollBy({ left: -step, behavior: "smooth" });
  });
   





}
