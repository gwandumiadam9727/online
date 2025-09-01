// Display current date
function updateDate() {
  const now = new Date();
  const options = {
    weekday: "long",
    year: "numeric",
    month: "long",
    day: "numeric",
  };
  document.getElementById("current-date").textContent = now.toLocaleDateString(
    "en-US",
    options
  );
}
updateDate();

// Dropdown toggle for My Applications
const appBtn = document.getElementById("app-btn");
const appMenu = document.getElementById("app-menu");

appBtn.addEventListener("click", function () {
  appMenu.style.display = appMenu.style.display === "block" ? "none" : "block";
});
