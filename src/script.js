var video = document.querySelector("#webcam");

var pauseButton = document.querySelector("#pause");

var canvas = document.getElementById("canvas");

canvas.width = 0;
canvas.height= 0;

var canvasctx = canvas.getContext("2d");

var isPaused = false;
pauseButton.disabled = true;
pauseButton.textContent = "Pause";

var canvasBuffer = null;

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
}

function flushcanvas() {
	canvas.width = 0;
	canvas.height = 0;
}

function drawImage(imageSrc) {
	var image = new Image();
	image.src = imageSrc;
	image.onload = () => {
		canvasctx.drawImage(image, 0, 0);
		console.log('drew battler!')
	}
}

function drawImageToPos(e) {
	// these are about half the size of the image in X and Y
	var posX = e.pageX - canvas.offsetLeft - 170;
	var posY = e.pageY - canvas.offsetTop - 240;
	var image = new Image();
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
	
	var posX = e.pageX - canvas.offsetLeft - 170;
	var posY = e.pageY - canvas.offsetTop - 240;
	var image = new Image();
	image.src = './But_aserua1.webp';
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

canvas.addEventListener("dragenter", (event) => { saveCurrentCanvas(event) });
  
canvas.addEventListener("dragover", (event) => { drawTempPosition(event) });

canvas.addEventListener("dragleave", (event) => { restoreCanvas(event) });

canvas.addEventListener('drop', drawImageToPos, false);