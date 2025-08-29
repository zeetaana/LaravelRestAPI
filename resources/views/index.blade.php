<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Chat</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="chat-container">
        <div id="reply" class="chat-output">
            <p><b>AI:</b> Halo! Tanyakan apa saja ke saya 😊</p>
        </div>
        <div class="chat-input">
            <input type="text" id="prompt" placeholder="Ketik pertanyaanmu di sini..." onkeydown="if(event.key === 'Enter'){ askAI(); }">
            <button onclick="askAI()">Kirim</button>
        </div>
    </div>

    <script>
        function askAI() {
            let prompt = document.getElementById('prompt').value;

            if (prompt.trim() === "") return;

            // Tambahkan pertanyaan user ke tampilan
            let replyBox = document.getElementById('reply');
            let userMsg = document.createElement("p");
            userMsg.style.background = "#d1e7dd";
            userMsg.innerHTML = "<b>Anda:</b> " + prompt;
            replyBox.appendChild(userMsg);

            // Reset input
            document.getElementById('prompt').value = "";

            fetch("{{ url('/robot/chat') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ prompt: prompt })
            })
            .then(response => response.json())
            .then(data => {
                let aiMsg = document.createElement("p");
                aiMsg.innerHTML = "<b>AI:</b> " + data.deepseek_reply;
                replyBox.appendChild(aiMsg);
                replyBox.scrollTop = replyBox.scrollHeight; // auto scroll
            })
            .catch(error => console.error(error));
        }
    </script>
</body>
</html>
