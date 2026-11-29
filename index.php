<?php
session_start();
if (!isset($_SESSION['cid'])) {
    header("Location: Login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Glow Byte – Virtual Makeup</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<!-- MediaPipe FaceMesh -->
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh/face_mesh.js"></script>

<style>
*{box-sizing:border-box;margin:0;padding:0}
body{
  font-family:'Poppins',sans-serif;
  background:#fff8f5;
  color:#333;
  text-align:center;
}

/* HEADER */
header{
  background:#ff007f;
  padding:15px 40px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  color:white;
}
.header-right a{
  color:white;
  margin-left:20px;
  text-decoration:none;
  font-weight:600;
}

/* TITLE */
.page-title{
  background:linear-gradient(to right,#ff007f,#ff66a3);
  color:white;
  padding:30px;
  font-size:26px;
  font-weight:700;
}

/* CAMERA */
.camera-section{
  background:white;
  width:90%;
  max-width:600px;
  margin:35px auto;
  padding:25px;
  border-radius:14px;
  box-shadow:0 6px 20px rgba(0,0,0,.08);
}
video{
  width:100%;
  max-width:350px;
  border-radius:12px;
  border:2px solid #eee;
  margin-bottom:15px;
}

/* UPLOAD */
input[type="file"]{
  margin:20px auto;
  padding:10px;
  border-radius:6px;
  border:1px solid #ddd;
  width:90%;
  max-width:400px;
}

/* CONTROLS */
.controls{
  background:white;
  width:90%;
  max-width:650px;
  margin:30px auto;
  padding:25px;
  border-radius:18px;
  box-shadow:0 6px 20px rgba(0,0,0,.08);
  display:flex;
  flex-direction:column;
  gap:25px;
  text-align:left;
}

.makeup-block{
  background:#fff2f7;
  padding:18px;
  border-radius:14px;
}
.makeup-block h3{
  color:#ff007f;
  margin-bottom:12px;
}

/* COLOR + OPACITY ROW */
.color-row{
  display:flex;
  align-items:center;
  gap:15px;
}
.color-row label{
  font-size:13px;
  font-weight:600;
}
.color-row input[type="color"]{
  width:40px;
  height:32px;
  border:none;
  border-radius:6px;
  cursor:pointer;
}
.color-row input[type="range"]{
  flex:1;
}

/* BUTTONS */
button{
  background:#ff007f;
  color:white;
  border:none;
  padding:9px 18px;
  border-radius:8px;
  font-weight:600;
  cursor:pointer;
  margin-top:12px;
}
button:hover{background:#e60073}

.action-buttons{
  display:flex;
  justify-content:center;
  gap:15px;
}

/* CANVAS */
canvas{
  margin:35px auto;
  display:block;
  background:white;
  border-radius:14px;
  box-shadow:0 6px 20px rgba(0,0,0,.08);
  border:2px solid #eee;
}

/* FOOTER */
footer{
  background:#ff007f;
  color:white;
  padding:18px;
  margin-top:40px;
}
</style>
</head>

<body>

<header>
  <b>Glow Byte</b>
  <div class="header-right">
    <a href="cart.php">🛒 Cart</a>
    <a href="customer.php">Dashboard</a>
    <a href="Logout.php">Log Out</a>
  </div>
</header>

<div class="page-title">💄 Virtual Makeup</div>

<div class="camera-section">
  <video id="video" autoplay playsinline></video><br>
  <button onclick="startCamera()">🎥 Start Camera</button>
  <button onclick="capturePhoto()">📸 Capture Photo</button>
</div>

<input type="file" id="upload" accept="image/*">

<div class="controls">

  <div class="makeup-block">
    <h3>💄 Lipstick</h3>
    <div class="color-row">
      <input type="color" id="lipColor" value="#e91e63">
      <label>🎚 Opacity</label>
      <input type="range" id="lipOpacity" min="0.1" max="0.7" step="0.1" value="0.4">
    </div>
    <button onclick="applyLipstick()">Apply</button>
  </div>

  <div class="makeup-block">
    <h3>😊 Blush</h3>
    <div class="color-row">
      <input type="color" id="blushColor" value="#f48fb1">
      <label>🎚 Opacity</label>
      <input type="range" id="blushOpacity" min="0.1" max="0.7" step="0.1" value="0.35">
    </div>
    <button onclick="applyBlush()">Apply</button>
  </div>

  <div class="makeup-block">
    <h3>👁 Eyeshadow</h3>
    <div class="color-row">
      <input type="color" id="eyeColor" value="#8d6e63">
      <label>🎚 Opacity</label>
      <input type="range" id="eyeOpacity" min="0.1" max="0.7" step="0.1" value="0.35">
    </div>
    <button onclick="applyEyeshadow()">Apply</button>
  </div>

  <div class="action-buttons">
    <button onclick="resetMakeup()">♻ Reset</button>
    <button onclick="downloadImage()">⬇ Download</button>
  </div>

</div>

<canvas id="canvas" width="350" height="450"></canvas>

<footer>© 2025 Glow Byte</footer>

<script>
document.addEventListener("DOMContentLoaded",()=>{

const canvas=document.getElementById("canvas");
const ctx=canvas.getContext("2d");
const video=document.getElementById("video");

let landmarks=null;
let baseImageData=null;
let makeup={lip:false,blush:false,eye:false};

/* CAMERA */
window.startCamera=()=>{
  navigator.mediaDevices.getUserMedia({video:true})
    .then(s=>video.srcObject=s)
    .catch(()=>alert("Camera denied"));
};

/* CAPTURE */
window.capturePhoto=async()=>{
  ctx.drawImage(video,0,0,canvas.width,canvas.height);
  baseImageData=ctx.getImageData(0,0,canvas.width,canvas.height);
  await faceMesh.send({image:canvas});
  redraw();
};

/* UPLOAD */
upload.onchange=e=>{
  const img=new Image();
  img.onload=async()=>{
    ctx.drawImage(img,0,0,canvas.width,canvas.height);
    baseImageData=ctx.getImageData(0,0,canvas.width,canvas.height);
    await faceMesh.send({image:canvas});
    redraw();
  };
  img.src=URL.createObjectURL(e.target.files[0]);
};

/* FACEMESH */
const faceMesh=new FaceMesh({
  locateFile:f=>`https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh/${f}`
});
faceMesh.setOptions({maxNumFaces:1,refineLandmarks:true});
faceMesh.onResults(r=>{
  if(r.multiFaceLandmarks)landmarks=r.multiFaceLandmarks[0];
});

/* BUTTONS */
window.applyLipstick=()=>{makeup.lip=true;redraw();}
window.applyBlush=()=>{makeup.blush=true;redraw();}
window.applyEyeshadow=()=>{makeup.eye=true;redraw();}
window.resetMakeup=()=>{makeup={lip:false,blush:false,eye:false};redraw();}

/* DRAW */
function redraw(){
  if(!baseImageData||!landmarks)return;
  ctx.putImageData(baseImageData,0,0);
  if(makeup.lip)drawLip();
  if(makeup.blush)drawBlush();
  if(makeup.eye)drawEye();
}

function drawLip(){
  ctx.fillStyle=rgba(lipColor.value,lipOpacity.value);
  ctx.filter="blur(2px)";
  region([61,146,91,181,84,17,314,405,321,375,291]);
  ctx.filter="none";
}
function drawBlush(){
  ctx.fillStyle=rgba(blushColor.value,blushOpacity.value);
  ctx.filter="blur(12px)";
  region([50,187,205,207,36,142]);
  region([280,411,425,427,266,371]);
  ctx.filter="none";
}
function drawEye(){
  ctx.fillStyle=rgba(eyeColor.value,eyeOpacity.value);
  ctx.filter="blur(8px)";
  region([33,160,159,158,157,173,133]);
  region([263,387,386,385,384,398,362]);
  ctx.filter="none";
}

/* HELPERS */
function region(p){
  ctx.beginPath();
  p.forEach((i,x)=>{
    const X=landmarks[i].x*canvas.width;
    const Y=landmarks[i].y*canvas.height;
    x?ctx.lineTo(X,Y):ctx.moveTo(X,Y);
  });
  ctx.closePath();ctx.fill();
}
function rgba(h,a){
  const r=parseInt(h.slice(1,3),16);
  const g=parseInt(h.slice(3,5),16);
  const b=parseInt(h.slice(5,7),16);
  return `rgba(${r},${g},${b},${a})`;
}

/* DOWNLOAD */
window.downloadImage=()=>{
  const a=document.createElement("a");
  a.download="virtual-makeup.png";
  a.href=canvas.toDataURL();
  a.click();
};

});
</script>

</body>
</html>
