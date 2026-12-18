// Light and dark switch. The inline script in _includes/head.html applies
// the saved choice on page load. This file runs the footer button and keeps
// the cookie alive. See docs/design.md, Light and Dark Switch.
(function () {
  var COOKIE_NAME = "color-scheme";
  var ONE_YEAR_IN_SECONDS = 60 * 60 * 24 * 365;

  var root = document.documentElement;
  var button = document.getElementById("mode-switch");
  if (!button) {
    return;
  }
  var label = button.querySelector(".mode-switch-label");

  function readChoice() {
    var match = document.cookie.match(/(?:^|;\s*)color-scheme=(light|dark)(?:;|$)/);
    return match ? match[1] : null;
  }

  function saveChoice(scheme) {
    var cookie = COOKIE_NAME + "=" + scheme +
      "; Max-Age=" + ONE_YEAR_IN_SECONDS +
      "; Path=/; SameSite=Lax";
    // Leave Secure off on http://localhost, where some browsers refuse it.
    if (location.protocol === "https:") {
      cookie += "; Secure";
    }
    document.cookie = cookie;
  }

  function showState() {
    var isLight = root.classList.contains("light");
    label.textContent = isLight ? "switch to dark mode" : "switch to light mode";
  }

  button.addEventListener("click", function () {
    var isLight = root.classList.toggle("light");
    saveChoice(isLight ? "light" : "dark");
    showState();
  });

  // Write a saved choice again, so Safari's 7-day limit on cookies that a
  // script sets starts over on each visit.
  var saved = readChoice();
  if (saved) {
    saveChoice(saved);
  }

  showState();
  button.hidden = false;
})();
