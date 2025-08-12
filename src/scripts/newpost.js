const video = document.querySelector("#webcam");
let webcam_issues = false

const pauseButton = document.querySelector("#pause");

const postButton = document.querySelector("#post-button");

const previousImagesSection = document.querySelector("#previous-images");

const useWebcamSection = document.getElementById("using-webcam");
const useFileSection = document.getElementById("using-file");

const imageFile = document.getElementById("image-file");
imageFile.onchange = () => imageFromFile();

const canvas = document.getElementById("canvas");
const imageFromCanvas = document.getElementById("imageFromCanvas");

let dragged_image = ""
let dragged_image_offsetX = 0
let dragged_image_offsetY = 0

let dragged_image_width = 0
let dragged_image_height = 0

const HEIGHT = 450;
const WIDTH = 600;


// Format:
// [
//	image: dataURL string,
//	stickers:
//	[
//		{
//			name: string,
//			posX: int,
//			posY: int
//		}
//	]
// ]
let imageAndStickers = {
	image: "",
	stickers: []
};
let imageAndStickersTmp = {
	image: "",
	stickers: []
};

let previousImages = [];

canvas.width = 0;
canvas.height= 0;
canvas.style.display = "none";

let canvasctx = canvas.getContext("2d", { willReadFrequently: true });

let isPaused = false;
pauseButton.disabled = true;
postButton.disabled = true;
pauseButton.textContent = "Pause";

let canvasBuffer = null;

function useWebcam() {
	useWebcamSection.style.display = "block";
	useFileSection.style.display = "none";
	video.style.display = video.paused ? "none" : "block";
	canvas.style.display = video.paused && webcam_issues === false ? "block" : "none";
	postButton.disabled = !video.paused;

	imageAndStickers = imageAndStickersTmp;
	imageAndStickersTmp = {
		image: "",
		stickers: []
	};

	if (imageAndStickers.stickers.length < 1)
		postButton.disabled = true;
	
	if (video.paused) {
		var img = new Image();
		img.onload = () => {
			setCanvasFromFile(img);
			imageAndStickers.stickers.forEach((sticker) => {
				drawImage("img/" + sticker.name, sticker.posX, sticker.posY);
			});
		}
	
		img.src = imageAndStickers.image;
	}
}

function useFile() {
	useWebcamSection.style.display = "none";
	useFileSection.style.display = "block";
	video.style.display = "none";
	canvas.style.display = "none";
	postButton.disabled = true;
	if (!isPaused)
		pauseWebcam(false);

	imageAndStickersTmp = imageAndStickers;
	imageAndStickers = {
		image: "",
		stickers: []
	};
	postButton.disabled = true;
}

function sendImageToBack() {
	fetch("/api/createPost.php", {
		method: "POST",
		body: JSON.stringify(imageAndStickers),
		headers: {
			"Content-Type": "application/json; charset=UTF-8"
	}
	})
	.then((response) => {
		if (response.status >= 200 && response.status < 300) {
			return response.text()
		}
		throw new Error(response.statusText)
	})
	.then((data) => {
		data = JSON.parse(data);
		location.href = "/post/" + data["post"];
	})
}

function addImageToHistory() {
	const node = document.createElement("img");
	node.className = "sticker ungrabbable";
	node.src = imageAndStickers.image;

	node.addEventListener("click", (event) => {
		var img = new Image();
		img.onload = () => setCanvasFromFile(img, false);
	
		img.src = event.target.src;

		imageAndStickers.stickers = [];

		if (!isPaused)
			pauseWebcam(false);
		postButton.disabled = true;
	});

	previousImagesSection.appendChild(node);

	if (imageAndStickers.image !== "") {
		previousImages.push(structuredClone(imageAndStickers));
		if (previousImages.length > 8) {
			previousImages.splice(0, 1);
			previousImagesSection.removeChild(previousImagesSection.firstElementChild)
		}
	}
}

function setImageFromCanvas (add_to_history = true) {
	let dataURL = canvas.toDataURL("image/png");
	imageAndStickers.image = dataURL;

	if (add_to_history)
		addImageToHistory();
}

function imageFromFile() {
	var input =  imageFile;

	if (!input || !input.files[0])
		return ;

	var file = input.files[0];
	var fr = new FileReader();
	fr.onload = () => onLoadFile(fr);

    fr.readAsDataURL(file);
}

function onLoadFile(fr) {
	var img = new Image();
	img.onload = () => setCanvasFromFile(img);

	img.src = fr.result;
}

function setCanvasFromFile(img, add_to_history = true) {
	canvas.width = WIDTH;
	canvas.height = HEIGHT;

	const scalex = WIDTH / img.width;
	const scaley = HEIGHT / img.height;

	canvasctx.scale(scalex, scaley);

	canvasctx.drawImage(img, 0, 0);

	let imageData = canvasctx.getImageData(0, 0, HEIGHT, WIDTH);

	canvasctx.setTransform(1, 0, 0, 1, 0, 0);

	canvasctx.putImageData(imageData, 0, 0);

	canvas.style.display = "block";

	setImageFromCanvas(add_to_history);
}


function saveStickerToPos(e) {
	e.preventDefault?.();

	let [posX, posY] = getRealPosition(e);

	let split_image_name = dragged_image.split('/')

	imageAndStickers["stickers"].push({
		name: split_image_name[split_image_name.length - 1],
		posX: posX,
		posY: posY,
		width: dragged_image_width,
		height: dragged_image_height
	});
	postButton.disabled = false;
}



if (navigator.mediaDevices.getUserMedia) {
  navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" } })
    .then(function (stream) {
      video.srcObject = stream;
    })
    .catch(function (error) {
      console.log("An error occured from the getUserMedia API:", error);
	  webcam_issues = true
    });
}

function pauseWebcam (do_capture = true) {
	if (isPaused === false)
	{
		video.pause();
		video.style.display = "none";
		if (do_capture)
			capture();
	}
	else
	{
		video.play();
		video.style.display = "block";
		flushcanvas();
		imageAndStickers["stickers"] = [];
		postButton.disabled = true;
	}
}

video.onpause = () => {
	isPaused = true;
	pauseButton.textContent = "Play";
}

video.onplay = () => {
	isPaused = false;
	pauseButton.textContent = "Pause";
	postButton.disabled = true;
}

function capture() {
	canvas.width = video.videoWidth;
	canvas.height = video.videoHeight;
	canvasctx.drawImage(video, 0, 0, video.videoWidth, video.videoHeight);
	canvas.style.display = "block";

	setImageFromCanvas();
}

function flushcanvas() {
	canvas.width = 0;
	canvas.height = 0;
	canvas.style.display = "none";
}

function saveCurrentCanvas(e) {
	e.preventDefault();

	let width = canvas.width;
	let height = canvas.height;

	canvasBuffer = canvasctx.getImageData(0, 0, width, height);
}

function drawImage(imageSrc, posX, posY) {
	posX = posX || 0;
	posY = posY || 0;

	let image = new Image();
	image.src = imageSrc;
	image.onload = () => {
		canvasctx.drawImage(image, posX, posY);
	}
}

function drawTempPosition(e) {
	e.preventDefault?.();

	let [posX, posY] = getRealPosition(e);

	let image = new Image();
	image.src = dragged_image;
	image.onload = () => {
		canvasctx.putImageData(canvasBuffer, 0, 0);
		canvasctx.drawImage(image, posX, posY);
	}
}

function getRealPosition(e) {
	let rect = canvas.getBoundingClientRect();
    let scaleX = canvas.width / rect.width;
    let scaleY = canvas.height / rect.height;

	return [
		(e.clientX - rect.left) * scaleX - (dragged_image_offsetX),
		(e.clientY - rect.top) * scaleY - (dragged_image_offsetY)
	]
}

function restoreCanvas(e) {
	e.preventDefault?.();
	canvasctx.putImageData(canvasBuffer, 0, 0);
}

function selectStickerTouch(e) {
	e.preventDefault();

	selectSticker.call(this);
	saveCurrentCanvas(e);
}

function selectSticker() {
	dragged_image = this.src
	dragged_image_offsetX = this.naturalWidth / 2
	dragged_image_offsetY = this.naturalHeight / 2
	dragged_image_width = this.naturalWidth
	dragged_image_height = this.naturalHeight
}

function handleTouchMove(e) {
	e = e.touches[0];

	let rect = canvas.getBoundingClientRect();
	let top = rect.top;
	let bottom = rect.bottom;

	if (e.pageY >= top && e.pageY <= bottom)
		drawTempPosition(e);
	else
		restoreCanvas(e);
}

function handleTouchEnd(e) {
	e = e.changedTouches[0];

	let rect = canvas.getBoundingClientRect();
	let top = rect.top;
	let bottom = rect.bottom;

	if (e.pageY >= top && e.pageY <= bottom) {
		saveStickerToPos(e);
	}
}

let items = document.querySelectorAll('.sticker');
items.forEach(function (item) {
  item.addEventListener('dragstart', selectSticker);
  item.addEventListener('touchstart', selectStickerTouch);
  item.addEventListener("touchmove", (event) => { handleTouchMove(event) });
  item.addEventListener('touchend', (event) => { handleTouchEnd(event) });
  //item.addEventListener('dragend', handleDragEnd);
});

video.addEventListener('loadeddata', () => { pauseButton.disabled = false }, false);

canvas.addEventListener("dragenter", (event) => { saveCurrentCanvas(event) });
  
canvas.addEventListener("dragover", (event) => { drawTempPosition(event) });

canvas.addEventListener("dragleave", (event) => { restoreCanvas(event) });

canvas.addEventListener('drop', (event) => { saveStickerToPos(event) });

