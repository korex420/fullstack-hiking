const reviewList = document.getElementById("reviews");
const form = document.getElementById("review-form");

// textContent keeps anything a user typed from running as code
function addText(parent, tag, text) {
  const element = document.createElement(tag);
  element.textContent = text;
  parent.appendChild(element);
}

async function loadReviews() {
  try {
    const response = await fetch(reviewList.dataset.url);
    if (!response.ok) throw new Error("Request failed");
    const reviews = await response.json();

    reviewList.replaceChildren();
    if (reviews.length === 0) addText(reviewList, "p", "No reviews yet.");

    reviews.forEach((review) => {
      const card = document.createElement("div");
      card.className = "card card-body mb-2";
      addText(card, "strong", `${review.name}: ${review.rating} out of 5`);
      addText(card, "p", review.comment);

      if (review.photo) {
        const image = document.createElement("img");
        image.src = `/uploads/${review.photo}`;
        image.alt = `Photo from ${review.name}`;
        image.className = "img-fluid rounded";
        image.style.maxWidth = "320px";
        card.appendChild(image);
      }
      reviewList.appendChild(card);
    });
  } catch (error) {
    reviewList.textContent = "Reviews could not be loaded.";
  }
}

// Phone photos are large, so shrink them before uploading
async function shrink(file) {
  const bitmap = await createImageBitmap(file);
  const scale = Math.min(1, 1280 / Math.max(bitmap.width, bitmap.height));
  const canvas = document.createElement("canvas");
  canvas.width = Math.round(bitmap.width * scale);
  canvas.height = Math.round(bitmap.height * scale);
  canvas.getContext("2d").drawImage(bitmap, 0, 0, canvas.width, canvas.height);
  return new Promise((resolve) => canvas.toBlob(resolve, "image/jpeg", 0.8));
}

if (form) {
  form.addEventListener("submit", async (event) => {
    event.preventDefault();
    const message = document.getElementById("review-status");
    const button = form.querySelector("button");
    button.disabled = true;
    message.textContent = "Posting...";

    try {
      const data = new FormData(form);
      const file = form.photo.files[0];
      if (file) data.set("photo", await shrink(file), "photo.jpg");

      const response = await fetch(form.action, { method: "POST", body: data });
      const result = await response.json();

      if (result.csrf) {
        document
          .querySelectorAll('input[name="csrf_test_name"]')
          .forEach((input) => {
            input.value = result.csrf;
          });
      }

      if (response.ok) {
        form.reset();
        message.textContent = "Review posted.";
        loadReviews();
      } else {
        message.textContent =
          result.errors?.join(" ") ?? "Please reload the page and try again.";
      }
    } catch (error) {
      message.textContent =
        "Could not post your review. Reload the page and try again.";
    }

    button.disabled = false;
  });
}

loadReviews();
