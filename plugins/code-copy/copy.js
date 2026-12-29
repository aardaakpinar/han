window.addEventListener("load", function () {
	document.querySelectorAll(".post-body pre").forEach(function (pre) {
		var code = pre.innerText;
		var button = document.createElement("button");
		button.type = "button";
		button.className = "copy-code";
		button.textContent = "Copy";
		button.addEventListener("click", function () {
			if (!navigator.clipboard) { button.textContent = "Copy needs HTTPS"; return; }
			navigator.clipboard.writeText(code).then(
				function () { button.textContent = "Copied"; },
				function () { button.textContent = "Copy failed"; }
			);
		});
		pre.prepend(button);
	});
});
