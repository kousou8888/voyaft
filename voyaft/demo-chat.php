<?php
// demo-chat.php
$page_title = 'AI接客チャット デモ体験';
require_once 'includes/header.php'; // 既存のヘッダーを読み込み
?>

<style>
    /* デモページ専用のCSS（LINE風のUI） */
    .demo-hero {
        padding: 60px 20px;
        text-align: center;
        background: #f4f7f6;
    }
    .chat-container {
        max-width: 500px;
        margin: -40px auto 60px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        height: 600px;
    }
    .chat-header {
        background: #2c3e50;
        color: #fff;
        padding: 15px 20px;
        text-align: center;
        font-weight: bold;
    }
    .chat-box {
        flex: 1;
        padding: 20px;
        overflow-y: auto;
        background: #e9ecef;
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    .message {
        max-width: 80%;
        padding: 12px 16px;
        border-radius: 20px;
        line-height: 1.5;
        font-size: 0.95rem;
        word-wrap: break-word;
    }
    .message.ai {
        background: #fff;
        color: #333;
        align-self: flex-start;
        border-bottom-left-radius: 4px;
    }
    .message.user {
        background: #1abc9c;
        color: #fff;
        align-self: flex-end;
        border-bottom-right-radius: 4px;
    }
    .chat-input-area {
        padding: 15px;
        background: #fff;
        border-top: 1px solid #ddd;
        display: flex;
        gap: 10px;
    }
    .chat-input-area input {
        flex: 1;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 25px;
        outline: none;
    }
    .chat-input-area button {
        background: #2c3e50;
        color: #fff;
        border: none;
        padding: 0 20px;
        border-radius: 25px;
        cursor: pointer;
        font-weight: bold;
        transition: 0.3s;
    }
    .chat-input-area button:hover {
        background: #1a252f;
    }
    .loading {
        font-size: 0.8rem;
        color: #777;
        align-self: flex-start;
        display: none;
    }
</style>

<section class="demo-hero">
    <div class="container">
        <h2>24時間働く「AI店主」デモ体験</h2>
        <p>実店舗の接客ノウハウを学習したAIが、お客様の気分に合わせて商品を提案します。<br>
        試しに<strong>「甘いお菓子に合うお茶」「夜寝る前に飲みたい」「美味しいお茶の飲み方とは？」</strong>などと入力してみてください。</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="chat-container">
            <div class="chat-header">
                🍵 お茶屋 AI店主
            </div>
            
            <div class="chat-box" id="chatBox">
                <div class="message ai">
                    いらっしゃいませ！日本茶専門店のAI店主です。<br>
                    本日はどのような気分ですか？ お好みに合わせたお茶をご提案します。
                </div>
                <div class="loading" id="loadingIndicator">AI店主がお茶を厳選中...</div>
            </div>

            <div class="chat-input-area">
                <input type="text" id="userInput" placeholder="メッセージを入力..." onkeypress="handleKeyPress(event)">
                <button onclick="sendMessage()">送信</button>
            </div>
        </div>
    </div>
</section>

<script>
    // ★ここに取得したGeminiのAPIキーを入れます
    const API_KEY = 'YOUR_API_KEY_HERE'; 

    async function sendMessage() {
        const inputField = document.getElementById('userInput');
        const message = inputField.value.trim();
        if (!message) return;

        // 1. ユーザーのメッセージを画面に追加
        addMessage(message, 'user');
        inputField.value = '';

        // 2. ローディング表示
        const loading = document.getElementById('loadingIndicator');
        const chatBox = document.getElementById('chatBox');
        chatBox.appendChild(loading); // ローディングを一番下に移動
        loading.style.display = 'block';
        chatBox.scrollTop = chatBox.scrollHeight;

        // 3. AI（Gemini）への指示書（プロンプト）の作成
        const prompt = `
        あなたは、大分市にある日本茶専門店「髙倉園」の知識豊富で温かいベテラン店主です。
        九州産茶葉（八女茶、知覧茶など）をブレンドしたオリジナルブランド「豊八」をはじめ、美味しいお茶を販売しています。
        お客様の以下の要望に合わせて、最適な日本茶の提案と、温かい接客メッセージを150文字程度で返信してください。
        
        お客様の要望: ${message}
        `;

        try {
            // 4. APIへリクエスト送信
            const response = await fetch(`https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=${API_KEY}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    contents: [{ parts: [{ text: prompt }] }]
                })
            });

            const data = await response.json();
            const aiText = data.candidates[0].content.parts[0].text;

            // 5. AIの回答を画面に追加
            loading.style.display = 'none';
            addMessage(aiText, 'ai');

        } catch (error) {
            loading.style.display = 'none';
            addMessage('申し訳ありません、ただいま店主が席を外しております。通信エラーが発生しました。', 'ai');
            console.error('Error:', error);
        }
    }

    // 画面にメッセージの吹き出しを追加する関数
    function addMessage(text, sender) {
        const chatBox = document.getElementById('chatBox');
        const msgDiv = document.createElement('div');
        msgDiv.className = `message ${sender}`;
        // 改行を<br>に変換して表示
        msgDiv.innerHTML = text.replace(/\n/g, '<br>');
        
        // ローディング表示の前に挿入
        const loading = document.getElementById('loadingIndicator');
        chatBox.insertBefore(msgDiv, loading);
        
        // 一番下までスクロール
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    // Enterキーでも送信できるようにする
    function handleKeyPress(event) {
        if (event.key === 'Enter') {
            sendMessage();
        }
    }
</script>

<?php require_once 'includes/footer.php'; ?>