var video = document.querySelector("#webcam");

var pauseButton = document.querySelector("#pause");

var canvas = document.getElementById("canvas");

var isPaused = false;
pauseButton.disabled = true;
pauseButton.textContent = "Pause";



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
		video.pause();
	else
		video.play();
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
	canvas
	  .getContext("2d")
	  .drawImage(video, 0, 0, video.videoWidth, video.videoHeight);
}

function drawImage() {
	var image = new Image();
	image.src = "./But_aserua1.webp";
	canvas
	  .getContext("2d")
	  .drawImage(image, 0, 0);
	console.log('drew battler!')
}