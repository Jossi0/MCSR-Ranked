function populateCommunityPost(container) {
	const post = container.dataset;
	const setText = (selector, value) => {
		container.querySelector(selector).textContent = value || "";
	};

	const avatar = container.querySelector(".user-avatar");
	const avatarImage = avatar.querySelector("img");
	if (/^avatar-[1-3]$/.test(post.avatarStyle || "")) {
		avatar.classList.add(post.avatarStyle);
	}
	avatarImage.src = post.avatar;
	avatarImage.alt = `${post.author} profile picture`;

	const rankTag = container.querySelector(".rank-tag");
	const rankIcon = rankTag.querySelector(".rank-tag-icon");
	if (post.rankImage) {
		rankIcon.src = post.rankImage;
		rankIcon.alt = `${post.rank} rank icon`;
		rankIcon.style.display = "inline-block";
	} else {
		rankIcon.removeAttribute("src");
		rankIcon.style.display = "none";
	}

	setText("[data-post-author]", post.author);
	setText("[data-post-rank]", post.rank);
	setText("[data-post-time]", post.time);
	setText("[data-post-category]", post.category);
	setText("[data-post-text]", post.text);
	setText("[data-post-likes]", post.likes);
	setText("[data-post-reactions]", post.reactions);
	setText("[data-post-comments]", post.comments);

	const runCard = container.querySelector("[data-post-run]");
	if (!post.runName || !post.runImage) {
		runCard.remove();
		return;
	}

	const runVisual = runCard.querySelector(".run-visual");
	const runImage = runVisual.querySelector("img");
	runCard.classList.toggle("run-card-dark", post.runTheme === "dark");
	runVisual.classList.toggle("run-visual-dark", post.runTheme === "dark");
	runImage.src = post.runImage;
	runImage.alt = post.runAlt || `${post.runName} run screenshot`;
	setText("[data-run-name]", post.runName);
	setText("[data-run-time]", post.runTime);
	setText("[data-run-elo]", post.runElo);
	setText("[data-run-change]", post.runChange);
}

document.addEventListener("DOMContentLoaded", () => {
	document.querySelectorAll("[data-component]").forEach(async (container) => {
		const componentName = container.dataset.component;
		const isDesktopPage = window.location.pathname.includes("/desktop/");
		const componentBase = isDesktopPage ? "../components" : "components";
		const rootBase = isDesktopPage ? "../" : "";
		const fallbackHtml = {
			"top-bar": `
				<header class="topbar">
					<a class="logo" href="${rootBase}index.html" aria-label="MCSR Ranked home">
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
					<a class="nav-item" href="${rootBase}index.html" aria-label="Home"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 11.5 12 4l9 7.5v8a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-8Z" /></svg></a>
					<a class="nav-item" href="${rootBase}leaderboard.html" aria-label="Leaderboard"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20V11h4v9H4Zm6 0V5h4v15h-4Zm6 0V8h4v12h-4Z" /></svg></a>
					<a class="nav-item live" href="${rootBase}live.html" aria-label="Live"><span>LIVE</span></a>
					<a class="nav-item" href="${rootBase}community.html" aria-label="Community"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm8-1a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7ZM2 20a6 6 0 0 1 12 0v1H2v-1Zm13 1v-1a7.5 7.5 0 0 0-1.1-3.9A5.5 5.5 0 0 1 22 20v1h-7Z" /></svg></a>
					<a class="nav-item" href="${rootBase}profile.html" aria-label="Profile"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Zm-8 9a8 8 0 0 1 16 0H4Z" /></svg></a>
				</nav>
			`
		};

		try {
			const response = await fetch(`${componentBase}/${componentName}.html?v=2`, {
				cache: "no-store"
			});

			if (!response.ok) {
				throw new Error(`Could not load ${componentName}`);
			}

			container.innerHTML = await response.text();
			if (componentName === "community-post") {
				populateCommunityPost(container);
			}
		} catch (error) {
			container.innerHTML = fallbackHtml[componentName] || "";
			console.warn(`Falling back to inline ${componentName} HTML:`, error);
		}

		if (container.querySelectorAll("a[href]").length > 0) {
			container.querySelectorAll("a[href]").forEach((link) => {
				const targetPath = new URL(link.getAttribute("href"), window.location.href).pathname;
				link.classList.toggle("active", targetPath === window.location.pathname);
			});
		}
	});
});
