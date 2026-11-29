<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Glow Byte – AI Assistant</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>
:root{
  --accent:#ff007f;
  --accent2:#ff66a3;
  --bg:#fff8f5;
  --panel:#ffffff;
  --radius:14px;
}

*{box-sizing:border-box;margin:0;padding:0}
body{
  font-family:Poppins,Arial;
  background:var(--bg);
  color:#222;
}

/* HEADER */
header{
  background:linear-gradient(90deg,var(--accent),var(--accent2));
  padding:14px 30px;
  color:#fff;
  display:flex;
  justify-content:space-between;
  align-items:center;
}
header h1{font-size:20px}

/* LAYOUT */
.container{
  max-width:1000px;
  margin:30px auto;
  padding:20px;
}
.panel{
  background:var(--panel);
  padding:20px;
  border-radius:var(--radius);
  box-shadow:0 10px 25px rgba(0,0,0,0.05);
}

/* CHAT */
#chatbox{
  height:500px;
  overflow-y:auto;
  padding:15px;
  border-radius:12px;
  background:#fff;
  border:1px solid #eee;
  display:flex;
  flex-direction:column;
  gap:10px;
}
.msg{
  max-width:75%;
  padding:12px 14px;
  border-radius:12px;
  font-size:14px;
}
.user{
  align-self:flex-end;
  background:#ffe0ef;
}
.bot{
  align-self:flex-start;
  background:#e9fff0;
}

/* INPUT */
.input-wrap{
  display:flex;
  gap:10px;
  margin-top:12px;
}
input{
  flex:1;
  padding:12px;
  border-radius:10px;
  border:1px solid #ddd;
}
button{
  background:linear-gradient(90deg,var(--accent),var(--accent2));
  color:#fff;
  border:none;
  padding:12px 18px;
  border-radius:10px;
  cursor:pointer;
  font-weight:600;
}

/* QUICK BUTTONS */
.quick-btn{
  width:100%;
  padding:10px;
  margin-bottom:8px;
  border-radius:10px;
  border:1px solid #eee;
  background:#fff;
  cursor:pointer;
}
footer{
  margin-top:20px;
  background:#000;
  color:#fff;
  text-align:center;
  padding:14px;
}
</style>
</head>

<body>

<header>
  <h1>Glow Byte</h1>
  <span>AI Chat Assistant</span>
</header>

<div class="container">
  <div class="panel">
    <h2>Glow Byte AI Assistant</h2><br>

    <div style="display:grid;grid-template-columns:1fr 300px;gap:20px">

      <!-- CHAT AREA -->
      <div>
        <div id="chatbox"></div>

        <div class="input-wrap">
          <input id="userInput" placeholder="Ask anything about Glow Byte...">
          <button onclick="sendMessage()">Send</button>
        </div>
      </div>

      <!-- RIGHT PANEL -->
      <div>
        <div class="panel">
          <b>Quick Prompts</b><br><br>
          <button class="quick-btn" onclick="quick('5 minute skincare routine')">5-min routine</button>
          <button class="quick-btn" onclick="quick('Best service for acne')">Acne service</button>
          <button class="quick-btn" onclick="quick('Trending makeup looks')">Trending looks</button>
          <button class="quick-btn" onclick="quick('How to book appointment')">How to book</button>
        </div>
      </div>

    </div>
  </div>

  <footer>© <span id="year"></span> Glow Byte</footer>
</div>

<script>
const chatbox = document.getElementById("chatbox");
const userInput = document.getElementById("userInput");

function addMsg(text, type){
  const div = document.createElement("div");
  div.className = "msg " + type;
  div.textContent = text;
  chatbox.appendChild(div);
  chatbox.scrollTop = chatbox.scrollHeight;
}

function quick(text){
  userInput.value = text;
  sendMessage();
}

async function sendMessage(){
  const msg = userInput.value.trim();
  if(!msg) return;

  addMsg(msg,"user");
  userInput.value="";
  addMsg("Typing...","bot");

  const res = await fetch("ask_ai.php",{
    method:"POST",
    headers:{ "Content-Type":"application/json" },
    body:JSON.stringify({message:msg})
  });

  const data = await res.json();
  chatbox.lastChild.remove();
  addMsg(data.reply,"bot");
}

document.getElementById("year").textContent=new Date().getFullYear();
</script>

</body>
</html>
