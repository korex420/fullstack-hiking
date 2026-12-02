const button = document.getElementById("near-me");
const statusText = document.getElementById("status");
const list = document.getElementById("trails");

// Haversine formula: distance in km between two points on Earth
function distanceKm(lat1, lon1, lat2, lon2) {
  const rad = (deg) => (deg * Math.PI) / 180;
  const a =
    Math.sin(rad(lat2 - lat1) / 2) ** 2 +
    Math.cos(rad(lat1)) *
      Math.cos(rad(lat2)) *
      Math.sin(rad(lon2 - lon1) / 2) ** 2;
  return 6371 * 2 * Math.asin(Math.sqrt(a));
}

function sortTrails(lat, lon) {
  const trails = [...list.querySelectorAll(".trail")];

  trails.forEach((trail) => {
    trail.km = distanceKm(
      lat,
      lon,
      Number(trail.dataset.lat),
      Number(trail.dataset.lon),
    );
    trail.querySelector(".distance").textContent =
      `${trail.km.toFixed(1)} km away`;
  });

  trails
    .sort((a, b) => a.km - b.km)
    .forEach((trail) => list.appendChild(trail));
  statusText.textContent = "Nearest trails first.";
}

button.addEventListener("click", () => {
  if (!navigator.geolocation) {
    statusText.textContent = "Your browser does not support location.";
    return;
  }

  statusText.textContent = "Finding you...";

  navigator.geolocation.getCurrentPosition(
    ({ coords }) => {
      const place = { lat: coords.latitude, lon: coords.longitude };
      localStorage.setItem("lastLocation", JSON.stringify(place));
      sortTrails(place.lat, place.lon);
    },
    () => {
      statusText.textContent = "Could not get your location.";
    },
  );
});

const saved = localStorage.getItem("lastLocation");
if (saved) {
  const place = JSON.parse(saved);
  sortTrails(place.lat, place.lon);
}
