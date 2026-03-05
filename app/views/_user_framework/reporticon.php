<style>
:root{
  --primary:#324d6a;
  --primary-dark:#495a6d;
  --overlay-bg:rgba(0,0,0,0.32);
  --bubble-ai-bg:#f1f5fb;
  --bubble-me-bg:var(--primary);
  --radius:14px;
}

/* overlay */
#overlay{
  position:fixed; inset:0;
  background:var(--overlay-bg);
  display:none; z-index:9998;
  backdrop-filter: blur(2px);
}

/* floating button */
#reportBtn{
  position:fixed; right:30px; bottom:30px;
  width:50px; height:50px; border-radius:50%;
  background:var(--primary); color:#fff;
  display:flex; align-items:center; justify-content:center;
  cursor:pointer; z-index:9999;
  box-shadow:0 12px 30px rgba(0,0,0,.25);
  transition:transform .18s ease, background .18s ease;
}
#reportBtn:hover{ background:var(--primary-dark); transform:translateY(-2px) scale(1.03); }
#reportBtn:active{ transform:translateY(0) scale(.98); }

/* chat panel */
#chatBox{
  position:fixed; right:25px; bottom:100px;
  width:360px; max-width:calc(100vw - 40px);
  background:#fff; border-radius:var(--radius);
  box-shadow:0 18px 60px rgba(0,0,0,.32);
  display:none; flex-direction:column;
  overflow:hidden; z-index:9999;

  transform: translateY(10px) scale(.98);
  opacity:0;
  transition: transform .18s ease, opacity .18s ease;
}
#chatBox.open{
  transform: translateY(0) scale(1);
  opacity:1;
}

/* header - gradient halus */
#chatHeader{
  background: linear-gradient(135deg, var(--primary), #2b415a);
  color:#fff;
  padding:14px 16px;
  font-weight:700;
  display:flex; align-items:center; justify-content:space-between;
}
#chatHeader .title{
  display:flex; flex-direction:column; gap:2px;
}
#chatHeader .title span:first-child{
  font-size:16px; letter-spacing:.2px;
}
#chatHeader .title .status{
  font-size:12px; opacity:.9;
  display:flex; align-items:center; gap:6px;
}
#chatHeader .title .dot-online{
  width:8px; height:8px; border-radius:50%;
  background:#2ecc71; box-shadow:0 0 0 3px rgba(46,204,113,.25);
}

/* close button */
#chatClose{
  width:34px; height:34px;
  border:none; border-radius:10px;
  background:rgba(255,255,255,.14);
  color:#fff;
  cursor:pointer;
  display:flex; align-items:center; justify-content:center;
  transition: background .18s ease, transform .18s ease;
}
#chatClose:hover{ background:rgba(255,255,255,.22); transform: scale(1.04); }

/* body */
#chatBody{
  padding:14px;
  height:320px;
  overflow-y:auto;

  /* background pattern halus */
  background:
    radial-gradient(circle at 10% 10%, rgba(50,77,106,.06) 0 22%, transparent 23%),
    radial-gradient(circle at 90% 30%, rgba(50,77,106,.05) 0 18%, transparent 19%),
    linear-gradient(180deg, #f7f9fc, #ffffff);
}

/* scrollbar halus */
#chatBody::-webkit-scrollbar{ width:10px; }
#chatBody::-webkit-scrollbar-thumb{
  background:rgba(0,0,0,.12);
  border-radius:10px;
  border:3px solid transparent;
  background-clip: content-box;
}

.msgRow{ display:flex; margin:10px 0; }
.msgRow.ai{ justify-content:flex-start; }
.msgRow.me{ justify-content:flex-end; }

.bubble{
  max-width:82%;
  padding:10px 14px;
  border-radius:16px;
  line-height:1.45;
  font-size:14px;
  word-wrap:break-word;
  box-shadow:0 8px 22px rgba(0,0,0,.08);
  position:relative;
  animation: pop .14s ease;
}
@keyframes pop{ from{ transform:translateY(4px); opacity:.7 } to{ transform:translateY(0); opacity:1 } }

.bubble.ai{
  background:#fff;
  border:1px solid rgba(0,0,0,.08);
  border-top-left-radius:8px;
}
.bubble.me{
  background:var(--bubble-me-bg);
  color:#fff;
  border-top-right-radius:8px;
}

/* tail bubble */
.bubble.ai:after{
  content:"";
  position:absolute;
  left:-6px; top:14px;
  width:12px; height:12px;
  background:#fff;
  border-left:1px solid rgba(0,0,0,.08);
  border-bottom:1px solid rgba(0,0,0,.08);
  transform: rotate(45deg);
}
.bubble.me:after{
  content:"";
  position:absolute;
  right:-6px; top:14px;
  width:12px; height:12px;
  background:var(--bubble-me-bg);
  transform: rotate(45deg);
}

.meta{
  font-size:11px;
  opacity:.7;
  margin-top:6px;
}

/* typing dots */
.typing{ display:inline-flex; gap:4px; align-items:center; }
.dot{
  width:6px; height:6px; border-radius:50%;
  background:#667; animation:bounce 1s infinite;
}
.dot:nth-child(2){ animation-delay:.15s; }
.dot:nth-child(3){ animation-delay:.3s; }
@keyframes bounce{
  0%,80%,100%{ transform:translateY(0); opacity:.35; }
  40%{ transform:translateY(-4px); opacity:1; }
}

/* input */
#chatInput{
  display:flex; gap:10px;
  padding:12px;
  border-top:1px solid rgba(0,0,0,.08);
  background:#fff;
}
#reportText{
  flex:1;
  border:1px solid rgba(0,0,0,.14);
  border-radius:12px;
  padding:12px 12px;
  resize:none;
  height:46px;
  outline:none;
  font-size:14px;
  transition:border .15s ease, box-shadow .15s ease;
}
#reportText:focus{
  border-color: rgba(50,77,106,.65);
  box-shadow:0 0 0 4px rgba(50,77,106,.12);
}

/* send button + loading */
#sendBtn{
  background:var(--primary);
  color:#fff;
  border:none; border-radius:12px;
  padding:0 18px;
  cursor:pointer;
  min-width:74px;
  display:flex; align-items:center; justify-content:center;
  transition: background .18s ease, transform .18s ease, opacity .18s ease;
}
#sendBtn:hover{ background:var(--primary-dark); transform:translateY(-1px); }
#sendBtn:disabled{
  opacity:.7; cursor:not-allowed; transform:none;
}

@media(max-width:420px){
  #chatBox{ right:10px; bottom:85px; width:calc(100vw - 20px); }
  #chatBody{ height:260px; }
}
</style>

<div id="overlay"></div>

<div id="reportBtn">
    <i class="fa-solid fa-circle-question"></i>
</div>

<div id="chatBox">
  <div id="chatHeader">
    <div class="title">
      <span>UKRIDA AI</span>
      <div class="status"><span class="dot-online"></span>Online</div>
    </div>
    <button id="chatClose" aria-label="Close">✕</button>
  </div>

  <div id="chatBody">
    <div class="msgRow ai">
      <div class="bubble ai">
        Halo! Ada yang bisa kami bantu?
        <div class="meta">Tips: Enter kirim • Shift+Enter baris baru</div>
      </div>
    </div>
  </div>

  <div id="chatInput">
    <textarea id="reportText" placeholder="Tulis pertanyaan anda..."></textarea>
    <button id="sendBtn" onclick="sendReport()">Kirim</button>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {

    const btn = document.getElementById("reportBtn");
    const box = document.getElementById("chatBox");
    const overlay = document.getElementById("overlay");
    const closeBtn = document.getElementById("chatClose");   
    const textarea = document.getElementById("reportText");

    function openChat(){
      box.style.display = "flex";
      overlay.style.display = "block";
      requestAnimationFrame(() => box.classList.add("open"));
      textarea.focus();
    }
    function closeChat(){
      box.classList.remove("open");
      overlay.style.display = "none";
      setTimeout(()=>{ box.style.display = "none"; }, 170);
    }

    btn.addEventListener("click", openChat);
    overlay.addEventListener("click", closeChat);
    closeBtn.addEventListener("click", closeChat);

    textarea.addEventListener("keydown", function(e){
        if (e.key === "Enter" && !e.shiftKey) {
            e.preventDefault();
            sendReport();
        }
    });
});

function appendBubble(type,  html) {
    const chatBody = document.getElementById("chatBody");
    const bubble = document.createElement("div");
    bubble.className = "bubble " + (type === "me" ? "me" : "ai");
    bubble.innerHTML = html;
    
    const row = document.createElement("div");
    row.className = "msgRow " + (type === "me" ? "me" : "ai");
    row.appendChild(bubble);
    
    chatBody.appendChild(row);
    chatBody.scrollTop = chatBody.scrollHeight;
    return bubble;
}

function escapeHtml(str){
  return String(str)
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/\"/g, "&quot;")
    .replace(/'/g, "&#039;");
}

function sendReport() {

    const textarea = document.getElementById("reportText");
    const text = textarea.value.trim();
    if (!text) return;

    appendBubble("me", escapeHtml(text).replace(/\n/g, "<br>"));

    const chatBody = document.getElementById("chatBody");
    textarea.value = "";

    chatBody.scrollTop = chatBody.scrollHeight;

    const typingBubble = appendBubble("ai",
        "<span class='typing'><span class='dot'></span><span class='dot'></span><span class='dot'></span></span>"
    );

    fetch("/testukridaai/public/index.php?url=dashboard/agent/ask", {
      method: "POST",
      headers: {"Content-Type":"application/x-www-form-urlencoded"},
      body: "message=" + encodeURIComponent(text)
    })
    .then(r => r.text())
    .then(raw => {
        const typingElem = document.getElementById("typing");
        if (typingElem) typingElem.remove();
        if (typeof typingBubble !== 'undefined' && typingBubble && typingBubble.remove) typingBubble.remove();

        let data;
        try { data = JSON.parse(raw); }
        catch(e){
            appendBubble("ai", "<span style='color:#c0392b'><b>Error:</b> Response bukan JSON</span>");
            console.log("RAW NOT JSON:", raw);
            return;
        }

        if (data.status) {
          const msg = escapeHtml((data.solution || data.answer || "-").toString()).replace(/\n/g,"<br>");
          appendBubble("ai", msg);
        } else {
            appendBubble("ai", "<span style='color:red'><b>AI:</b><br>" + escapeHtml(data.answer || data.message || "Terjadi error") + "</span>");
        }
    })
    .catch(err => {
        const typingElem = document.getElementById("typing");
        if (typingElem) typingElem.remove();
        if (typeof typingBubble !== 'undefined' && typingBubble && typingBubble.remove) typingBubble.remove();

      appendBubble("ai", "<span style='color:#c0392b'><b>Error:</b> "+err.message+"</span>");
    });
}
</script>