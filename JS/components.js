document.addEventListener("DOMContentLoaded", () => {
	document.querySelectorAll("[data-component]").forEach(async (container) => {
		const componentName = container.dataset.component;
		const fallbackHtml = {
			"top-bar": `
				<header class="topbar">
					<a class="logo" href="index.html" aria-label="MCSR Ranked home">
						<span>RANK</span>
						<span>ED</span>
					</a>

					<button class="search-btn" type="button" aria-label="Search">
						<svg viewBox="0 0 24 24" aria-hidden="true">
							<circle cx="10.5" cy="10.5" r="6.5"></circle>
							<path d="m16 16 5 5"></path>
						</svg>
					</button>
				</header>
			`,
			"nav-bar": `
				<nav class="bottom-nav" aria-label="Main navigation">
					<a class="nav-item" href="index.html" aria-label="Home"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 11.5 12 4l9 7.5v8a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-8Z" /></svg></a>
					<a class="nav-item" href="leaderboard.html" aria-label="Leaderboard"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20V11h4v9H4Zm6 0V5h4v15h-4Zm6 0V8h4v12h-4Z" /></svg></a>
					<a class="nav-item live" href="live.html" aria-label="Live"><span>LIVE</span></a>
					<a class="nav-item" href="community.html" aria-label="Community"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm8-1a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7ZM2 20a6 6 0 0 1 12 0v1H2v-1Zm13 1v-1a7.5 7.5 0 0 0-1.1-3.9A5.5 5.5 0 0 1 22 20v1h-7Z" /></svg></a>
					<a class="nav-item" href="profile.html" aria-label="Profile"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Zm-8 9a8 8 0 0 1 16 0H4Z" /></svg></a>
				</nav>
			`
		};

		try {
			const response = await fetch(`components/${componentName}.html?v=2`, {
				cache: "no-store"
			});

			if (!response.ok) {
				throw new Error(`Could not load ${componentName}`);
			}

			container.innerHTML = await response.text();
		} catch (error) {
			container.innerHTML = fallbackHtml[componentName] || "";
			console.warn(`Falling back to inline ${componentName} HTML:`, error);
		}

		if (container.querySelectorAll("a[href]").length > 0) {
			container.querySelectorAll("a[href]").forEach((link) => {
				const currentPage = window.location.pathname.split("/").pop() || "index.html";
				link.classList.toggle("active", link.getAttribute("href") === currentPage);
			});
		}
	});
});
