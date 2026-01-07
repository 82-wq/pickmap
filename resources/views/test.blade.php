<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebSocket Client</title>
</head>
<body>
<h2>WebSocket Client</h2>
<input type="text" id="message" placeholder="پیام خود را وارد کنید">
<button id="send">ارسال</button>
<pre id="output"></pre>

<script>
    const output = document.getElementById('output');
    const messageInput = document.getElementById('message');
    const sendButton = document.getElementById('send');

    const socket = new WebSocket('ws://127.0.0.1:8080');

    socket.onopen = function() {
        output.textContent += 'Connection established!\n';
    };

    socket.onmessage = function(event) {
        output.textContent += 'Message from server: ' + event.data + '\n';
    };

    sendButton.onclick = function() {
        const message = messageInput.value;

        if (socket.readyState === WebSocket.OPEN) {
            socket.send(message);
        } else {
            console.log("WebSocket is not open. Current state: " + socket.readyState);
        }
        messageInput.value = '';
    };
</script>
</body>
</html>
