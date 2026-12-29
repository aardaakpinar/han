/* Theme switch + local draft autosave. */
window.addEventListener("load", function () {
	var root = document.documentElement;
	var toggle = document.querySelector("[data-theme-toggle]");
	if (toggle) toggle.addEventListener("click", function () {
		var current = root.getAttribute("data-theme");
		var dark = current === "dark" || (current !== "light" && matchMedia("(prefers-color-scheme: dark)").matches);
		var next = dark ? "light" : "dark";
		root.setAttribute("data-theme", next);
		try { localStorage.setItem("forum-theme", next); } catch (e) {}
	});

	// Only empty editors (new thread, reply); edit forms are left alone.
	document.querySelectorAll("[data-editor] textarea").forEach(function (ta) {
		if (ta.defaultValue !== "") return;
		var key = "draft:" + location.pathname + ":" + ta.id;
		try {
			var saved = sessionStorage.getItem(key);
			if (saved && !ta.value) {
				ta.value = saved;
				ta.dispatchEvent(new Event("input", { bubbles: true }));
			}
			ta.addEventListener("input", function () {
				if (ta.value) sessionStorage.setItem(key, ta.value);
				else sessionStorage.removeItem(key);
			});
			if (ta.form) ta.form.addEventListener("submit", function () { sessionStorage.removeItem(key); });
		} catch (e) {}
	});
});

// Drafts must not survive logout on a shared computer.
document.addEventListener("submit", function (e) {
	if (e.target.querySelector('input[name="action"][value="logout"]')) {
		try { sessionStorage.clear(); } catch (err) {}
	}
});
