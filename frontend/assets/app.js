// Dynamically calculate base paths to support both XAMPP and Terminal (php -S)
// This splits the path at '/frontend' to find the project root (e.g. '/pms-website' or '')
const projectRoot = window.location.pathname.split("/frontend")[0];
const API_BASE = `${projectRoot}/backend/api`;
const BASE_URL = `${projectRoot}/frontend`;

const App = {
  // Helper for fetch requests
  async request(endpoint, method = "GET", data = null) {
    const options = {
      method,
      headers: {
        "Content-Type": "application/json",
      },
    };

    if (data) {
      options.body = JSON.stringify(data);
    }

    try {
      const response = await fetch(`${API_BASE}${endpoint}`, options);
      const result = await response.json();
      return { ok: response.ok, status: response.status, ...result };
    } catch (error) {
      console.error("API Error:", error);
      // Check if we are on file:// protocol, which causes this
      if (window.location.protocol === "file:") {
        return {
          ok: false,
          message:
            "Please run this project via XAMPP (http://localhost/pms-website/frontend/...)",
        };
      }
      return { ok: false, message: "Network error occurred" };
    }
  },

  // Auth helpers
  saveUser(user) {
    localStorage.setItem("user", JSON.stringify(user));
  },

  getUser() {
    return JSON.parse(localStorage.getItem("user"));
  },

  logout() {
    this.request("/auth/logout.php", "POST");
    localStorage.removeItem("user");
    window.location.href = `${BASE_URL}/login.html`;
  },

  checkAuth(requiredRole = null) {
    const user = this.getUser();
    if (!user) {
      window.location.href = `${BASE_URL}/login.html`;
      return null;
    }

    if (requiredRole) {
      const roles = Array.isArray(requiredRole) ? requiredRole : [requiredRole];

      if (!roles.includes(user.role)) {
        // Redirect to appropriate dashboard based on actual role
        if (user.role === "superadmin")
          window.location.href = `${BASE_URL}/superadmin/dashboard.html`;
        else if (user.role === "admin")
          window.location.href = `${BASE_URL}/admin/dashboard.html`;
        else window.location.href = `${BASE_URL}/student/dashboard.html`;
        return null;
      }
    }

    // Display user name in topbar if element exists
    const userNameEl = document.getElementById("user-name");
    if (userNameEl) {
      userNameEl.textContent = user.name;
    }

    return user;
  },

  // UI Helpers
  showAlert(message, type = "error") {
    const alertBox = document.getElementById("alert-box");
    if (alertBox) {
      alertBox.textContent = message;
      alertBox.className = `alert alert-${type}`;
      alertBox.style.display = "block";
      setTimeout(() => {
        alertBox.style.display = "none";
      }, 3000);
    } else {
      alert(message);
    }
  },

  // Role-Based UI Rendering
  renderNav() {
    const user = this.getUser();
    if (!user) return;

    // Find all elements with data-allowed-role attribute
    const restrictedElements = document.querySelectorAll("[data-allowed-role]");

    restrictedElements.forEach((el) => {
      const allowedRoles = el.getAttribute("data-allowed-role").split(",");
      if (allowedRoles.includes(user.role)) {
        el.style.display = ""; // Show
      } else {
        el.style.display = "none"; // Hide
      }
    });
  },
};

// Logout handler
document.addEventListener("DOMContentLoaded", () => {
  // Check Environment Immediately
  if (window.location.protocol === "file:") {
    document.body.innerHTML = `
            <div style="font-family: sans-serif; text-align: center; margin-top: 50px; padding: 20px;">
                <h1 style="color: #e74c3c;">⚠️ Incorrect Usage Detected</h1>
                <p style="font-size: 1.2rem;">You are running this project directly from the file system (file://).</p>
                <p style="font-size: 1.1rem;">Please use <strong>XAMPP</strong> to run this project.</p>
                <hr style="width: 50%; margin: 20px auto;">
                <h3>How to fix:</h3>
                <ol style="display: inline-block; text-align: left;">
                    <li>Ensure XAMPP Apache is running.</li>
                    <li>Open your browser and type: <br><strong><a href="http://localhost/pms-website/frontend/index.html">http://localhost/pms-website/frontend/index.html</a></strong></li>
                </ol>
            </div>
        `;
    return; // Stop execution
  }

  // Check Environment Immediately
  if (window.location.protocol === "file:") {
    // ... existing check ...
    document.body.innerHTML = `...`; // omitted for brevity in replacement if not changing
    // Wait, I should not replace the whole block if I can avoid it.
    // Let me try to just append the call at the end of the listener.
  }

  // Previous content...
  const logoutBtn = document.getElementById("logout-btn");
  if (logoutBtn) {
    logoutBtn.addEventListener("click", (e) => {
      e.preventDefault();
      App.logout();
    });
  }

  // Render Role-Based UI
  App.renderNav();
});
