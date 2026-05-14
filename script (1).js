// Example HashTable Implementation
class HashTable {
  constructor(size = 10) {
    this.buckets = new Array(size).fill().map(() => []);
  }

  _hash(key) {
    let hash = 0;
    for (let char of key) {
      hash += char.charCodeAt(0);
    }
    return hash % this.buckets.length;
  }

  insert(feedback) {
    const index = this._hash(feedback.email);
    this.buckets[index].push(feedback);
  }

  getAll() {
    return this.buckets.flat();
  }
}

const table = new HashTable();

// UI Elements
const form = document.getElementById("feedback-form");
const nameInput = document.getElementById("name");
const emailInput = document.getElementById("email");
const ratingInput = document.getElementById("rating");
const commentInput = document.getElementById("comment");
const feedbackList = document.getElementById("feedback-list");
const bucketsDiv = document.getElementById("buckets");
const sortSelect = document.getElementById("sort-by");

// Submit Feedback
form.addEventListener("submit", (e) => {
  e.preventDefault();

  const feedback = {
    id: Date.now(),
    name: nameInput.value,
    email: emailInput.value,
    rating: parseInt(ratingInput.value),
    comment: commentInput.value,
    date: new Date()
  };

  table.insert(feedback);
  render();
  form.reset();

  // success animation
  feedbackList.firstChild.classList.add("pulse");
  setTimeout(() => feedbackList.firstChild.classList.remove("pulse"), 600);
});

// Render Feedback
function render() {
  feedbackList.innerHTML = "";
  let feedbacks = table.getAll();

  // Sorting
  const sortBy = sortSelect.value;
  if (sortBy === "date_desc") feedbacks.sort((a,b)=> b.date - a.date);
  if (sortBy === "date_asc") feedbacks.sort((a,b)=> a.date - b.date);
  if (sortBy === "rating_desc") feedbacks.sort((a,b)=> b.rating - a.rating);
  if (sortBy === "rating_asc") feedbacks.sort((a,b)=> a.rating - b.rating);

  // Render list
  feedbacks.forEach(fb => {
    const card = document.createElement("div");
    card.className = "feedback-card";
    card.innerHTML = `
      <h4>${fb.name} <small>(${fb.email})</small></h4>
      <div class="rating">${"⭐".repeat(fb.rating)}</div>
      <p>${fb.comment}</p>
      <small>${fb.date.toLocaleString()}</small>
    `;
    feedbackList.prepend(card);
  });

  // Render buckets
  bucketsDiv.innerHTML = "";
  table.buckets.forEach((bucket, idx) => {
    const div = document.createElement("div");
    div.className = "bucket";
    div.innerHTML = `<strong>Bucket ${idx}</strong><br>${bucket.length} item(s)`;
    bucketsDiv.appendChild(div);
  });
}

// Sort & Refresh
document.getElementById("apply-sort").addEventListener("click", render);
document.getElementById("refresh").addEventListener("click", render);
// Theme Toggle with Animated Icon
const themeBtn = document.getElementById("theme-toggle");

// Wrap the icon in a span for rotation animation
themeBtn.innerHTML = '<span>🌙</span>';

themeBtn.addEventListener("click", () => {
  const currentTheme = document.body.getAttribute("data-theme");
  const icon = themeBtn.querySelector("span");
  
  if (currentTheme === "light") {
    document.body.setAttribute("data-theme", "dark");
    icon.textContent = "🌙";
  } else {
    document.body.setAttribute("data-theme", "light");
    icon.textContent = "🌞";
  }
});

// Add pulse animation style dynamically
const style = document.createElement("style");
style.innerHTML = `
@keyframes pulse {
  0% { transform: scale(1); background: rgba(35,213,171,0.3); }
  50% { transform: scale(1.05); background: rgba(35,213,171,0.5); }
  100% { transform: scale(1); background: rgba(35,213,171,0.3); }
}
.pulse { animation: pulse 0.6s ease; }
`;
document.head.appendChild(style);