window.addEventListener("load", function () {
	var meta = document.querySelector('meta[name="emoji-map"]');
	if (!meta) return;
	var map = JSON.parse(meta.content);
	var codes = Object.keys(map);

	document.querySelectorAll("[data-editor] textarea").forEach(function (ta) {
		var list = document.createElement("div");
		list.className = "emoji-suggest";
		list.hidden = true;
		ta.after(list);
		var matches = [], active = 0, query = "";

		function close() { list.hidden = true; matches = []; }

		function pick(i) {
			var end = ta.selectionStart;
			ta.setRangeText(matches[i] + " ", end - query.length, end, "end");
			close();
			ta.focus();
			ta.dispatchEvent(new Event("input", { bubbles: true }));
		}

		function draw() {
			list.textContent = "";
			matches.forEach(function (code, i) {
				var button = document.createElement("button");
				button.type = "button";
				button.textContent = map[code] + " " + code;
				if (i === active) button.className = "active";
				button.addEventListener("mousedown", function (e) { e.preventDefault(); });
				button.addEventListener("click", function () { pick(i); });
				list.appendChild(button);
			});
			list.hidden = !matches.length;
		}

		function update() {
			var found = ta.value.slice(0, ta.selectionStart).match(/(?:^|\s)(:[a-z0-9_+\-]+)$/i);
			if (!found) return close();
			query = found[1];
			var term = query.slice(1).toLowerCase();
			var starts = codes.filter(function (c) { return c.slice(1).indexOf(term) === 0; });
			var contains = codes.filter(function (c) { return c.slice(1).indexOf(term) > 0; });
			matches = starts.concat(contains).slice(0, 8);
			active = 0;
			draw();
		}

		ta.addEventListener("input", update);
		ta.addEventListener("click", update);
		ta.addEventListener("blur", close);
		ta.addEventListener("keydown", function (e) {
			if (list.hidden || e.ctrlKey || e.metaKey || e.isComposing) return;
			if (e.key === "ArrowDown" || e.key === "ArrowUp") {
				active = (active + (e.key === "ArrowDown" ? 1 : matches.length - 1)) % matches.length;
				draw();
			} else if (e.key === "Enter" || (e.key === "Tab" && !e.shiftKey)) {
				pick(active);
			} else if (e.key === "Escape") {
				close();
			} else {
				return;
			}
			e.preventDefault();
		});
	});
});
