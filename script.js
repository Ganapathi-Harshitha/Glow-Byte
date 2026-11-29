document.addEventListener("DOMContentLoaded", () => {

  /***********************
   * ELEMENTS & GLOBALS
   ***********************/
  const canvas = document.getElementById("canvas");
  const ctx = canvas.getContext("2d");
  const video = document.getElementById("video");

  let landmarks = null;
  let baseImageData = null;

  let makeupState = {
    lipstick: false,
    blush: false,
    eyeshadow: false
  };

  /***********************
   * START CAMERA
   ***********************/
  window.startCamera = function () {
    navigator.mediaDevices.getUserMedia({ video: true })
      .then(stream => video.srcObject = stream)
      .catch(() => alert("Camera permission denied"));
  };

  /***********************
   * CAPTURE PHOTO
   ***********************/
  window.capturePhoto = async function () {
    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
    baseImageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
    await faceMesh.send({ image: canvas });
    redrawAll();
  };

  /***********************
   * IMAGE UPLOAD
   ***********************/
  document.getElementById("upload").addEventListener("change", e => {
    const file = e.target.files[0];
    if (!file) return;

    const img = new Image();
    img.onload = async () => {
      ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
      baseImageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
      await faceMesh.send({ image: canvas });
      redrawAll();
    };
    img.src = URL.createObjectURL(file);
  });

  /***********************
   * MEDIAPIPE FACEMESH
   ***********************/
  const faceMesh = new FaceMesh({
    locateFile: file =>
      `https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh/${file}`
  });

  faceMesh.setOptions({
    maxNumFaces: 1,
    refineLandmarks: true,
    minDetectionConfidence: 0.5
  });

  faceMesh.onResults(results => {
    if (results.multiFaceLandmarks?.length) {
      landmarks = results.multiFaceLandmarks[0];
    }
  });

  /***********************
   * BUTTON HANDLERS
   ***********************/
  window.applyLipstick = function () {
    makeupState.lipstick = true;
    redrawAll();
  };

  window.applyBlush = function () {
    makeupState.blush = true;
    redrawAll();
  };

  window.applyEyeshadow = function () {
    makeupState.eyeshadow = true;
    redrawAll();
  };

  window.resetMakeup = function () {
    makeupState = { lipstick: false, blush: false, eyeshadow: false };
    redrawAll();
  };

  /***********************
   * REDRAW
   ***********************/
  function redrawAll() {
    if (!baseImageData || !landmarks) return;

    ctx.putImageData(baseImageData, 0, 0);

    if (makeupState.lipstick) drawLipstick();
    if (makeupState.blush) drawBlush();
    if (makeupState.eyeshadow) drawEyeshadow();
  }

  /***********************
   * MAKEUP DRAWING
   ***********************/
  function drawLipstick() {
    ctx.fillStyle = hexToRGBA(
      document.getElementById("lipColor").value,
      document.getElementById("lipOpacity").value
    );
    ctx.filter = "blur(2px)";
    drawRegion([61,146,91,181,84,17,314,405,321,375,291]);
    ctx.filter = "none";
  }

  function drawBlush() {
    ctx.fillStyle = hexToRGBA(
      document.getElementById("blushColor").value,
      document.getElementById("blushOpacity").value
    );
    ctx.filter = "blur(12px)";

    // Left cheek
    drawRegion([50,187,205,207,36,142]);

    // Right cheek
    drawRegion([280,411,425,427,266,371]);

    ctx.filter = "none";
  }

  function drawEyeshadow() {
    ctx.fillStyle = hexToRGBA(
      document.getElementById("eyeColor").value,
      document.getElementById("eyeOpacity").value
    );
    ctx.filter = "blur(8px)";

    // Left eye
    drawRegion([33,160,159,158,157,173,133]);

    // Right eye
    drawRegion([263,387,386,385,384,398,362]);

    ctx.filter = "none";
  }

  /***********************
   * HELPERS
   ***********************/
  function drawRegion(points) {
    ctx.beginPath();
    points.forEach((i, idx) => {
      const x = landmarks[i].x * canvas.width;
      const y = landmarks[i].y * canvas.height;
      idx === 0 ? ctx.moveTo(x, y) : ctx.lineTo(x, y);
    });
    ctx.closePath();
    ctx.fill();
  }

  function hexToRGBA(hex, alpha) {
    const r = parseInt(hex.slice(1, 3), 16);
    const g = parseInt(hex.slice(3, 5), 16);
    const b = parseInt(hex.slice(5, 7), 16);
    return `rgba(${r}, ${g}, ${b}, ${alpha})`;
  }

  /***********************
   * DOWNLOAD
   ***********************/
  window.downloadImage = function () {
    const link = document.createElement("a");
    link.download = "virtual-makeup.png";
    link.href = canvas.toDataURL();
    link.click();
  };

});
