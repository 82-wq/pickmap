<?php
$host = '127.0.0.1';
$port = 8080;

$socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
socket_set_option($socket, SOL_SOCKET, SO_REUSEADDR, 1);
socket_bind($socket, $host, $port);
socket_listen($socket);

echo "WebSocket server is running on ws://$host:$port\n";

$clients = [];

while (true) {
    $read = $clients;
    $read[] = $socket;

    // شناسه زمان برای جلوگیری از مصرف بیش از حد CPU
    $write = null;
    $except = null;

    // دریافت ورودی از سوکت
    if (socket_select($read, $write, $except, 0) < 1) {
        continue;
    }

    // بررسی ارتباطات جدید
    if (in_array($socket, $read)) {
        $newSocket = socket_accept($socket);
        $clients[] = $newSocket;

        // WebSocket handshake
        $buffer = socket_read($newSocket, 2048);
        $headers = [];

        // پردازش header های WebSocket
        preg_match('/Sec-WebSocket-Key: (.*)\r\n/', $buffer, $matches);
        $key = $matches[1];
        $acceptKey = base64_encode(pack('H*', sha1($key . '258EAFA5-E914-47DA-95CA-C5AB0DC85B11')));

        $headers[] = "HTTP/1.1 101 Switching Protocols";
        $headers[] = "Upgrade: websocket";
        $headers[] = "Connection: Upgrade";
        $headers[] = "Sec-WebSocket-Accept: $acceptKey\r\n\r\n";

        socket_write($newSocket, implode("\r\n", $headers));

        echo "New client connected\n";
        $read = array_diff($read, [$socket]);
    }

    foreach ($read as $key => $client) {
        $data = @socket_read($client, 1024, PHP_NORMAL_READ);

        if ($data === false) {
            // حذف کلاینت در صورت قطع ارتباط
            unset($clients[$key]); // تغییر به کلید آرایه
            echo "Client disconnected\n";
            continue;
        }

        // پردازش پیام دریافتی
        $data = trim($data);
        if (!empty($data)) {
            echo "Received data: $data\n";
            // پاسخ به کلاینت‌ها
            foreach ($clients as $sendClient) {
                if ($sendClient != $client) {
                    // ارسال پیام به کلاینت‌های دیگر
                    // جعبه پیغام Encode
                    $sendMessage = websocket_encode($data);
                    socket_write($sendClient, $sendMessage, strlen($sendMessage));
                }
            }
        }
    }
}

// تابع برای انکد کردن پیام
function websocket_encode($message) {
    $length = strlen($message);

    if ($length <= 125) {
        return chr(129) . chr($length) . $message; // اصلاح کد در این خط
    } elseif ($length > 125 && $length < 65536) {
        return chr(129) . chr(126) . pack('n', $length) . $message; // اصلاح کد در این خط
    } else {
        return chr(129) . chr(127) . pack('N', 0) . pack('N', $length) . $message; // اصلاح کد در این خط
    }
}

socket_close($socket);
?>
