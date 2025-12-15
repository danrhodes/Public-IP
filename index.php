<?php
$ip_address = $_SERVER['REMOTE_ADDR'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your IP Address</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css" rel="stylesheet">
    <style>
        .copy-btn {
            transition: all 0.3s ease;
        }
        .copy-btn:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body class="bg-gray-900 min-h-screen flex flex-col items-center justify-center p-4 text-gray-300">
    <div class="bg-gray-800 rounded-lg shadow-lg p-6 w-full max-w-md">
        <h1 class="text-3xl font-bold text-center text-blue-400 mb-6">Your IP Address</h1>
        
        <div class="bg-gray-700 border border-gray-600 rounded p-4 mb-4 flex justify-between items-center">
            <span class="font-mono text-lg" id="ip-address"><?php echo htmlspecialchars($ip_address); ?></span>
            <button class="copy-btn text-blue-400 hover:text-blue-300 focus:outline-none" onclick="copyIP()">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                </svg>
            </button>
        </div>

        <p class="text-center text-sm text-gray-400">This is your current public IP address.</p>
    </div>

    <script>
        function copyIP() {
            const ip = document.getElementById('ip-address').textContent;
            navigator.clipboard.writeText(ip).then(() => {
                const copyBtn = document.querySelector('.copy-btn');
                const originalHTML = copyBtn.innerHTML;
                copyBtn.innerHTML = '<span class="text-green-500">Copied!</span>';
                setTimeout(() => {
                    copyBtn.innerHTML = originalHTML;
                }, 2000);
            });
        }
    </script>
</body>
</html>