document.addEventListener("DOMContentLoaded", () => {
	const desktop = window.location.pathname.includes("/desktop/");
	const root = desktop ? "../" : "";
	const apiUrl = `${root}api.php`;
	const feed = document.querySelector("#community-posts");
	const feedStatus = document.querySelector("#community-feed-status");
	const form = document.querySelector("#create-post-form");
	const createButton = document.querySelector(".community-header .create-post-btn");
	const feedback = document.querySelector(".post-form-feedback");

	if (!feed || !form || !createButton) return;

	const showTime = (value) => {
		if (!value) return "";
		const parsed = new Date(String(value).replace(" ", "T") + (String(value).endsWith("Z") ? "" : "Z"));
		return Number.isNaN(parsed.getTime()) ? String(value) : parsed.toLocaleString();
	};

	async function loadPosts() {
		feedStatus.textContent = "Loading posts…";
		try {
			const [response, componentResponse] = await Promise.all([
				fetch(apiUrl, { headers: { Accept: "application/json" }, cache: "no-store" }),
				fetch(`${root}components/community-post.php`, { cache: "no-store" })
			]);
			const posts = await response.json();
			if (!response.ok || !Array.isArray(posts)) {
				throw new Error(posts.error || "Could not load posts.");
			}
			if (!componentResponse.ok) throw new Error("Could not load the post layout.");

			const template = await componentResponse.text();
			const cards = posts.map((post) => {
				const card = document.createElement("article");
				card.className = "post-card";
				card.innerHTML = template;
				const rank = String(post.Rank || "Unrated");
				const rankImage = ["coal", "iron", "gold", "emerald", "diamond", "netherite"].includes(rank.toLowerCase())
					? `${root}Images/ranks/${rank.toLowerCase()}.png`
					: "";
				Object.assign(card.dataset, {
					author: String(post.Brukernavn || "Unknown player"),
					avatar: `${root}Images/profile/profile.webp`,
					rank,
					rankImage,
					time: showTime(post.Opprettet),
					category: "Discussion",
					text: String(post.Innhold || ""),
					likes: "0",
					reactions: "0",
					comments: "0"
				});
				if (typeof populateCommunityPost === "function") populateCommunityPost(card);
				return card;
			});
			feed.replaceChildren(...cards);
			feedStatus.textContent = posts.length ? "" : "No posts yet. Be the first to post!";
		} catch (error) {
			feed.replaceChildren();
			feedStatus.textContent = error.message || "Could not load posts.";
		}
	}

	createButton.addEventListener("click", () => {
		const opening = form.hidden;
		form.hidden = !opening;
		createButton.setAttribute("aria-expanded", String(opening));
		if (opening) form.querySelector("input[name='brukernavn']").focus();
	});

	form.addEventListener("submit", async (event) => {
		event.preventDefault();
		const submitButton = form.querySelector("button[type='submit']");
		const formData = new FormData(form);
		submitButton.disabled = true;
		feedback.textContent = "Checking player and publishing…";

		try {
			const response = await fetch(apiUrl, {
				method: "POST",
				headers: { "Content-Type": "application/json", Accept: "application/json" },
				body: JSON.stringify({
					brukernavn: formData.get("brukernavn"),
					innhold: formData.get("innhold")
				})
			});
			const result = await response.json();
			if (!response.ok) throw new Error(result.error || "Could not publish the post.");

			form.reset();
			form.hidden = true;
			createButton.setAttribute("aria-expanded", "false");
			feedback.textContent = result.message || "Post published.";
			await loadPosts();
		} catch (error) {
			feedback.textContent = error.message || "Could not publish the post.";
		} finally {
			submitButton.disabled = false;
		}
	});

	loadPosts();
});
