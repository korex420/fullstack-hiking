const searchBox = document.getElementById("search");
const noResults = document.getElementById("no-results");
let timer;

async function runSearch() {
  const term = searchBox.value;

  try {
    const response = await fetch(`/search?q=${encodeURIComponent(term)}`);
    if (!response.ok) throw new Error("Search failed");
    const ids = await response.json();

    // Ignore an old reply if the user has typed more since
    if (term !== searchBox.value) return;

    document.querySelectorAll(".trail").forEach((card) => {
      card.classList.toggle("d-none", !ids.includes(Number(card.dataset.id)));
    });
    noResults.textContent = "No trails match your search.";
    noResults.classList.toggle("d-none", ids.length > 0);
  } catch (error) {
    noResults.textContent = "Search is unavailable. Please try again.";
    noResults.classList.remove("d-none");
  }
}

// Wait until typing pauses before asking the server
searchBox.addEventListener("input", () => {
  clearTimeout(timer);
  timer = setTimeout(runSearch, 300);
});
