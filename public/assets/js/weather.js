const box = document.getElementById("weather");

async function loadWeather() {
  const url =
    "https://api.open-meteo.com/v1/forecast" +
    `?latitude=${box.dataset.lat}&longitude=${box.dataset.lon}` +
    "&daily=temperature_2m_max,temperature_2m_min,precipitation_probability_max" +
    "&timezone=auto&forecast_days=5";

  try {
    const response = await fetch(url);
    if (!response.ok) throw new Error("Request failed");
    const { daily } = await response.json();

    box.innerHTML = daily.time
      .map(
        (date, i) => `
            <div class="col-6 col-md">
                <div class="card card-body text-center">
                    <strong>${new Date(date).toLocaleDateString("en-GB", { weekday: "short", day: "numeric" })}</strong>
                    <span>${daily.temperature_2m_max[i]}&deg; / ${daily.temperature_2m_min[i]}&deg;C</span>
                    <span>Rain: ${daily.precipitation_probability_max[i]}%</span>
                </div>
            </div>`,
      )
      .join("");
  } catch (error) {
    box.textContent = "Forecast unavailable. Please try again later.";
  }
}

loadWeather();
