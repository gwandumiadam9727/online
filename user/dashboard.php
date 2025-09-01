<?php
require '../includes/auth.php';
require '../config/db.php';
requireLogin();
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>User Dashboard Online Admission System</title>
    <link rel="stylesheet" href="./assets/css/dashboard.css">
    <style>
     * {
  margin: 0px;
}
header {
  display: flex;
  flex-direction: row;
  justify-content: space-between;
  justify-items: auto;
  background-color: #2c3e50;
  padding: 12px;
}
header i {
  font-size: 18px;
  font-weight: bolder;
  color: white;
}
header div {
  color: white;
  background-color: rgb(103, 128, 150);
  padding: 4px;
  border-radius: 3px;
}
.sideBar {
  display: flex;
  flex-direction: column;
  width: 20%;
  height: calc(100vh - 100px);
  background-color: #2c3e50;
  padding: 10px;
}
.sideBar button {
  color: white;
  background-color: rgb(103, 128, 150);
  padding: 8px;
  margin: 5px 0;
  border: none;
  border-radius: 4px;
  width: 100%;
  text-align: left;
  cursor: pointer;
}
.sideBar button:hover {
  background-color: #86ebd5;
  transition: all 0.4s ease;
}
.content {
  display: flex;
  flex-direction: row;
}
main {
  width: 80%;
  height: calc(100vh - 100px);
}
iframe {
  width: 100%;
  height: 100%;
  border: none;
}
.dropDown {
  display: none;
  flex-direction: column;
  background: #34495e;
  padding: 8px;
  border-radius: 4px;
  margin-bottom: 8px;
}
.dropDown a {
  color: white;
  text-decoration: none;
  padding: 4px 0;
  display: block;
}
.dropDown a:hover {
  text-decoration: underline;
}
footer, .footer {
  background-color: #2c3e50;
  color: white;
  text-align: center;
  padding: 10px;
  width: 100%;
}
.welcome-content {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  height: calc(100vh - 100px);
  text-align: center;
}
.welcome-content h1 {
  font-size: 36px;
  margin-bottom: 20px;
}
.welcome-content p {
  font-size: 18px;
  color: #555;
}

    </style>
  </head>
  <body>
    <header>
      <i>🎓 Online Admission System</i>
      <span id="current-date" style="color:white;"></span>
      <div>Myprofile</div>
    </header>
    <div class="content">
      <div class="sideBar">
        <button type="button" id="dashboard-btn">Dashboard</button>
        <button type="button" id="app-btn">MyApplication</button>
        <div class="dropDown" id="app-menu">
          <a href="./application.php" target="return">APPLY</a>
          <a href="status.php" target="return">Application Status</a>
          <a href="messages.php" target="return">Admin Messages</a>
        </div>
        <button onclick="window.location='../auth/logout.php'">Logout</button>
      </div>
      <main>
        <iframe
          name="return"
          src="welcome.php"
          frameborder="0"
        ></iframe>
      </main>
    </div>
    <div class="footer">
      <p>© <?php echo date("Y"); ?> Online Admission System. All rights reserved.</p>
    </div>
    <script>
      // Display current date
      function updateDate() {
        const now = new Date();
        const options = {
          weekday: "long",
          year: "numeric",
          month: "long",
          day: "numeric",
        };
        document.getElementById("current-date").textContent =
          now.toLocaleDateString("en-US", options);
      }

      updateDate();

      // Dropdown toggle
      const appBtn = document.getElementById("app-btn");
      const appMenu = document.getElementById("app-menu");
      appBtn.addEventListener("click", function () {
        appMenu.style.display =
          appMenu.style.display === "flex" ? "none" : "flex";
      });

      // Dashboard button loads dashboard.php
      document
        .getElementById("dashboard-btn")
        .addEventListener("click", function () {
          document.querySelector("iframe").src = "welcome.php";
        });

      // Close dropdown when clicking elsewhere
      document.addEventListener('click', function(e) {
        if (!appBtn.contains(e.target) && !appMenu.contains(e.target)) {
          appMenu.style.display = "none";
        }
      });
    </script>
  </body>
</html>