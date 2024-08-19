//https://stackoverflow.com/questions/3876299/merging-two-images-with-php

let video = document.querySelector("#webcam");

let pauseButton = document.querySelector("#pause");

let canvas = document.getElementById("canvas");
let imageFromCanvas = document.getElementById("imageFromCanvas");

let dragged_image = "./img/leosword.png"
let dragged_image_offsetX = 0
let dragged_image_offsetY = 0


canvas.width = 0;
canvas.height= 0;
canvas.style.display = "none";

let canvasctx = canvas.getContext("2d");

let isPaused = false;
pauseButton.disabled = true;
pauseButton.textContent = "Pause";

let canvasBuffer = null;

if (navigator.mediaDevices.getUserMedia) {
  navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" } })
    .then(function (stream) {
      video.srcObject = stream;
	  pauseButton.disabled = false;
    })
    .catch(function (error) {
      console.log("An error occured:", error);
    });
}

function setImageFromCanvas () {
	let dataURL = canvas.toDataURL("image/png");
	imageFromCanvas.value = dataURL;
	console.log(dataURL);
}

function pauseWebcam () {
	if (isPaused === false)
	{
		video.pause();
		video.style.display = "none";
		capture();
	}
	else
	{
		video.play();
		video.style.display = "block";
		flushcanvas();
	}
}

video.onpause = () => {
	isPaused = true;
	pauseButton.textContent = "Play";
}

video.onplay = () => {
	isPaused = false;
	pauseButton.textContent = "Pause";
}

function capture() {
	canvas.width = video.videoWidth;
	canvas.height = video.videoHeight;
	canvasctx.drawImage(video, 0, 0, video.videoWidth, video.videoHeight);
	console.log("drew canvas")
	canvas.style.display = "block";
}

function flushcanvas() {
	canvas.width = 0;
	canvas.height = 0;
	canvas.style.display = "none";
}

function drawImage(imageSrc) {
	let image = new Image();
	image.src = imageSrc;
	image.onload = () => {
		canvasctx.drawImage(image, 0, 0);
		console.log('drew battler!')
	}
}

function drawImageToPos(e) {
	// these are about half the size of the image in X and Y
	let posX = e.pageX - canvas.offsetLeft - 170;
	let posY = e.pageY - canvas.offsetTop - 240;
	let image = new Image();
	image.src = './But_aserua1.webp';
	image.onload = () => {
		canvasctx.drawImage(image, posX, posY);
		console.log('drew battler in a specific position!')
	}
}

function saveCurrentCanvas(e) {
	e.preventDefault();
	let width = canvas.width;
	let height = canvas.height;

	canvasBuffer = canvasctx.getImageData(0, 0, width, height);
	console.log("saved canvas")
}

function drawTempPosition(e) {
	e.preventDefault();
	
	let posX = e.pageX - canvas.offsetLeft - dragged_image_offsetX;
	let posY = e.pageY - canvas.offsetTop - dragged_image_offsetY;
	let image = new Image();
	image.src = dragged_image;
	image.onload = () => {
		canvasctx.putImageData(canvasBuffer, 0, 0);
		canvasctx.drawImage(image, posX, posY);
		console.log('drew battler quickly!')
	}
}

function restoreCanvas(e) {
	e.preventDefault();
	canvasctx.putImageData(canvasBuffer, 0, 0);
	console.log("restored canvas!");
}

function selectSticker(e) {
	dragged_image = this.src
	dragged_image_offsetX = this.naturalWidth / 2
	dragged_image_offsetY = this.naturalHeight / 2
}

let items = document.querySelectorAll('.sticker');
items.forEach(function (item) {
  item.addEventListener('dragstart', selectSticker);
  //item.addEventListener('dragend', handleDragEnd);
});

canvas.addEventListener("dragenter", (event) => { saveCurrentCanvas(event) });
  
canvas.addEventListener("dragover", (event) => { drawTempPosition(event) });

canvas.addEventListener("dragleave", (event) => { restoreCanvas(event) });

canvas.addEventListener('drop', drawImageToPos, false);