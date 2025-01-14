function likePost(postID) {
	let likeButton = document.getElementById("like-" + postID);
	fetch("/api/likePost.php", {
		method: "POST",
		body: JSON.stringify({"postID": postID}),
		headers: {
			"Content-Type": "application/json; charset=UTF-8"
	}
	})
	.then((response) => {
		if (response.status >= 200 && response.status < 300) {
			return response.text()
		}
		throw new Error(response.statusText);
	})
	.then((data) => {
		data = JSON.parse(data);
		if (likeButton.innerHTML.trim() === "♥")
            likeButton.innerHTML = "♡";
        else
            likeButton.innerHTML = "♥";
	})
}
