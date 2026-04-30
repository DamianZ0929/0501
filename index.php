<?php
// save as: love.php
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>給最特別的妳 💕</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", "PingFang TC", "Microsoft JhengHei", sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            min-height: 100vh;
            min-height: 100dvh;
            overflow-x: hidden;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* 飄落的愛心 */
        .heart {
            position: fixed;
            top: -50px;
            font-size: 20px;
            color: rgba(255, 255, 255, 0.6);
            animation: fall linear infinite;
            pointer-events: none;
            z-index: 1;
        }

        @keyframes fall {
            to {
                transform: translateY(100vh) rotate(360deg);
                opacity: 0;
            }
        }

        /* 主容器 */
        .container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 420px;
            text-align: center;
        }

        /* 卡片 */
        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 40px 28px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3), 0 0 0 1px rgba(255, 255, 255, 0.2);
            animation: fadeInUp 1s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* 大愛心圖標 */
        .big-heart {
            font-size: 64px;
            margin-bottom: 20px;
            display: inline-block;
            animation: heartbeat 1.5s ease-in-out infinite;
        }

        @keyframes heartbeat {
            0%, 100% { transform: scale(1); }
            14% { transform: scale(1.15); }
            28% { transform: scale(1); }
            42% { transform: scale(1.15); }
            70% { transform: scale(1); }
        }

        /* 標題 */
        h1 {
            font-size: 26px;
            color: #764ba2;
            margin-bottom: 8px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .subtitle {
            font-size: 14px;
            color: #999;
            margin-bottom: 28px;
            letter-spacing: 1px;
        }

        /* 文字區域 */
        .love-text {
            font-size: 17px;
            line-height: 2;
            color: #444;
            margin-bottom: 32px;
            min-height: 200px;
            text-align: left;
            padding: 0 4px;
        }

        .love-text .cursor {
            display: inline-block;
            width: 2px;
            height: 1.1em;
            background: #764ba2;
            margin-left: 2px;
            vertical-align: text-bottom;
            animation: blink 1s infinite;
        }

        @keyframes blink {
            0%, 50% { opacity: 1; }
            51%, 100% { opacity: 0; }
        }

        /* 簽名 */
        .signature {
            text-align: right;
            font-size: 15px;
            color: #888;
            margin-top: 12px;
            font-style: italic;
        }

        /* 按鈕區域 */
        .buttons {
            display: flex;
            gap: 16px;
            justify-content: center;
            margin-top: 8px;
            position: relative;
            min-height: 56px;
        }

        .btn {
            border: none;
            border-radius: 50px;
            padding: 14px 36px;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: inherit;
            -webkit-appearance: none;
            position: relative;
            white-space: nowrap;
        }

        .btn-yes {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-yes:active {
            transform: scale(0.95);
        }

        .btn-no {
            background: #f0f0f0;
            color: #888;
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            transition: all 0.3s ease;
        }

        /* 成功畫面 */
        .success-screen {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            z-index: 100;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            padding: 20px;
            text-align: center;
        }

        .success-screen.active {
            display: flex;
            animation: fadeIn 0.6s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .success-heart {
            font-size: 100px;
            animation: heartbeat 1s ease-in-out infinite;
            margin-bottom: 20px;
        }

        .success-text {
            color: white;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 12px;
            text-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        .success-sub {
            color: rgba(255,255,255,0.9);
            font-size: 16px;
            line-height: 1.8;
        }

        /* 煙花效果 */
        .firework {
            position: fixed;
            width: 4px;
            height: 4px;
            border-radius: 50%;
            pointer-events: none;
            z-index: 101;
        }

        /* 響應式微調 */
        @media (max-width: 380px) {
            .card {
                padding: 32px 20px;
            }
            h1 {
                font-size: 22px;
            }
            .love-text {
                font-size: 15px;
            }
            .big-heart {
                font-size: 52px;
            }
        }

        @media (min-width: 768px) {
            .card {
                padding: 50px 40px;
            }
            h1 {
                font-size: 30px;
            }
            .love-text {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>

    <!-- 飄落的愛心 -->
    <div id="hearts-container"></div>

    <!-- 主內容 -->
    <div class="container">
        <div class="card">
            <div class="big-heart">💖</div>
            <h1>給最特別的妳</h1>
            <div class="subtitle">這是一封寫給妳的信</div>
            
            <div class="love-text" id="loveText">
                <span id="typewriter"></span><span class="cursor"></span>
            </div>
            
            <div class="signature" id="signature" style="display:none;">
                —— Damian
            </div>

            <div class="buttons" id="buttons" style="display:none;">
                <button class="btn btn-yes" id="btnYes" onclick="sayYes()">我願意 💕</button>
                <button class="btn btn-no" id="btnNo" onclick="sayNo()">我想想</button>
            </div>
        </div>
    </div>

    <!-- 成功畫面 -->
    <div class="success-screen" id="successScreen">
        <div class="success-heart">💕</div>
        <div class="success-text">我就知道妳願意,Love u❤️</div>
        <div class="success-sub">
            我很期待以後有妳的每一天😘<br>
        </div>
    </div>

    <script>
        // 告白文字內容（可自行修改）
        const loveContent = `小妤，

之前有聊過,知道妳在意儀式感,我也覺得我好像也點敷衍（？
原本想寫個卡片的但我字很醜只會寫代碼,所以我就寫了這個小網頁給妳看 哈哈哈哈哈。

其實我想說這些話很久了,但我不知道怎麼說出口。
你問我喜歡妳什麼,我覺得很難用言語表達,但我想說的是,
每次見到妳，我的心情都會變得特別好。聽到妳的笑容和妳的聲音我感覺所有的疲憊都消失了,每天我都很期待我們晚上的聊天，因為那是我一天中最開心的時刻。

或許就像你說的,我們的關係進展太快了,
但在不知不覺中，妳已經成為我生活中最重要的人。
我想陪妳看每一場日出日落，想在妳開心的時候陪妳笑，在妳難過的時候給妳靠。未來的路，我想牽著妳的手一起走。

所以，我想認真地問妳：
「妳願意讓我成為那個陪伴妳的人嗎？」`;

        // 打字機效果
        const typewriter = document.getElementById('typewriter');
        const signature = document.getElementById('signature');
        const buttons = document.getElementById('buttons');
        let index = 0;

        function typeWriter() {
            if (index < loveContent.length) {
                const char = loveContent.charAt(index);
                if (char === '\n') {
                    typewriter.innerHTML += '<br>';
                } else {
                    typewriter.innerHTML += char;
                }
                index++;
                // 根據標點符號調整速度，營造自然感
                let speed = 45;
                if ('，。！？、'.includes(char)) speed = 250;
                if (char === '\n') speed = 400;
                setTimeout(typeWriter, speed);
            } else {
                // 打字完成後顯示簽名和按鈕
                setTimeout(() => {
                    signature.style.display = 'block';
                    signature.style.animation = 'fadeInUp 0.8s ease';
                    buttons.style.display = 'flex';
                    buttons.style.animation = 'fadeInUp 0.8s ease';
                }, 600);
            }
        }

        // 頁面載入後開始打字
        window.addEventListener('load', () => {
            setTimeout(typeWriter, 800);
            createHearts();
        });

        // 生成飄落的愛心
        function createHearts() {
            const container = document.getElementById('hearts-container');
            const heartSymbols = ['💕', '💖', '💗', '💓', '💝', '🌸', '✨'];
            
            setInterval(() => {
                const heart = document.createElement('div');
                heart.className = 'heart';
                heart.innerHTML = heartSymbols[Math.floor(Math.random() * heartSymbols.length)];
                heart.style.left = Math.random() * 100 + 'vw';
                heart.style.animationDuration = (Math.random() * 4 + 4) + 's';
                heart.style.fontSize = (Math.random() * 16 + 14) + 'px';
                container.appendChild(heart);
                
                setTimeout(() => heart.remove(), 9000);
            }, 600);
        }

        // 「我願意」按鈕
        function sayYes() {
            const successScreen = document.getElementById('successScreen');
            successScreen.classList.add('active');
            createFireworks();
            
            // 震動效果（手機支援的話）
            if (navigator.vibrate) {
                navigator.vibrate([100, 50, 100, 50, 200]);
            }
        }

        // 「我不願意」按鈕 - 會跑掉
        function sayNo() {
            const btn = document.getElementById('btnNo');
            const card = document.querySelector('.card');
            const cardRect = card.getBoundingClientRect();
            
            // 在卡片範圍內隨機位置
            const maxX = cardRect.width - btn.offsetWidth - 40;
            const maxY = 120; // 只在按鈕區域附近跑
            
            const randomX = Math.random() * maxX;
            const randomY = Math.random() * maxY - 60;
            
            btn.style.transform = `translate(${randomX - cardRect.width/2 + btn.offsetWidth/2}px, ${randomY}px)`;
            
            // 換文字
            const texts = ['不要考慮了嘛 🥺', '我很聽話的！ 🙏', '不要這樣嘛 😢', '點左邊那個啦 💕', '我會對妳很好的 🌹'];
            btn.innerText = texts[Math.floor(Math.random() * texts.length)];
            
            // 手機震動
            if (navigator.vibrate) {
                navigator.vibrate(30);
            }
        }

        // 煙花效果
        function createFireworks() {
            const colors = ['#ff6b6b', '#feca57', '#48dbfb', '#ff9ff3', '#54a0ff', '#5f27cd', '#ffffff'];
            
            for (let i = 0; i < 60; i++) {
                setTimeout(() => {
                    const fw = document.createElement('div');
                    fw.className = 'firework';
                    fw.style.left = Math.random() * window.innerWidth + 'px';
                    fw.style.top = Math.random() * window.innerHeight + 'px';
                    fw.style.background = colors[Math.floor(Math.random() * colors.length)];
                    fw.style.boxShadow = `0 0 6px ${fw.style.background}`;
                    document.body.appendChild(fw);
                    
                    // 爆炸擴散
                    const angle = Math.random() * Math.PI * 2;
                    const velocity = Math.random() * 150 + 50;
                    const tx = Math.cos(angle) * velocity;
                    const ty = Math.sin(angle) * velocity;
                    
                    fw.animate([
                        { transform: 'translate(0,0) scale(1)', opacity: 1 },
                        { transform: `translate(${tx}px, ${ty}px) scale(0)`, opacity: 0 }
                    ], {
                        duration: 1000 + Math.random() * 500,
                        easing: 'cubic-bezier(0, .9, .57, 1)'
                    }).onfinish = () => fw.remove();
                    
                }, i * 50);
            }
            
            // 持續放煙花
            setInterval(() => {
                if (!document.getElementById('successScreen').classList.contains('active')) return;
                for (let i = 0; i < 8; i++) {
                    setTimeout(() => {
                        const fw = document.createElement('div');
                        fw.className = 'firework';
                        fw.style.left = Math.random() * window.innerWidth + 'px';
                        fw.style.top = Math.random() * window.innerHeight * 0.7 + 'px';
                        fw.style.background = colors[Math.floor(Math.random() * colors.length)];
                        fw.style.boxShadow = `0 0 8px ${fw.style.background}`;
                        document.body.appendChild(fw);
                        
                        const angle = Math.random() * Math.PI * 2;
                        const velocity = Math.random() * 100 + 30;
                        const tx = Math.cos(angle) * velocity;
                        const ty = Math.sin(angle) * velocity;
                        
                        fw.animate([
                            { transform: 'translate(0,0) scale(1)', opacity: 1 },
                            { transform: `translate(${tx}px, ${ty}px) scale(0)`, opacity: 0 }
                        ], {
                            duration: 1200,
                            easing: 'ease-out'
                        }).onfinish = () => fw.remove();
                    }, i * 80);
                }
            }, 2000);
        }
    </script>
</body>
</html>