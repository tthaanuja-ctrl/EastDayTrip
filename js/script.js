const searchInput = document.getElementById("searchInput");
const categoryFilter = document.getElementById("categoryFilter");
const placeCards = document.querySelectorAll(".place-card");

function filterPlaces() {
    const searchText = searchInput.value.toLowerCase();
    const selectedCategory = categoryFilter.value.toLowerCase();

    placeCards.forEach(function(card) {
        const placeName = card.querySelector("h2").textContent.toLowerCase();
        const category = card.querySelector("p").textContent.toLowerCase();

        const matchesSearch = placeName.includes(searchText);

        const matchesCategory =
            selectedCategory === "all" ||
            category.includes(selectedCategory);

        if (matchesSearch && matchesCategory) {
            card.style.display = "block";
        } else {
            card.style.display = "none";
        }
    });
}

searchInput.addEventListener("input", filterPlaces);
categoryFilter.addEventListener("change", filterPlaces);