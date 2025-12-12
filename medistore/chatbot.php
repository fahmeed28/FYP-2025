<?php
include('./constant/layout/head.php');
include('./constant/layout/header.php');
include('./constant/layout/sidebar.php');
?>

<style>
    .chat-container {
        max-width: 600px;
        margin: 30px auto;
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 0 10px #ccc;
        font-family: Arial, sans-serif;
    }

    .chat-box {
        height: 400px;
        overflow-y: auto;
        border: 1px solid #ddd;
        padding: 15px;
        margin-bottom: 15px;
        background: #f1f1f1;
    }

    .chat-bubble {
        display: inline-block;
        padding: 10px 15px;
        border-radius: 20px;
        max-width: 80%;
        margin: 8px 0;
        font-size: 15px;
        line-height: 1.5;
    }

    .user-msg {
        text-align: right;
    }

    .user-msg .chat-bubble {
        background-color: #007bff;
        color: #fff;
        border-bottom-right-radius: 0;
    }

    .bot-msg {
        text-align: left;
    }

    .bot-msg .chat-bubble {
        background-color: #e0e0e0;
        color: #000;
        border-bottom-left-radius: 0;
    }

    .input-group {
        display: flex;
        gap: 10px;
    }

    #promptInput {
        flex: 1;
        padding: 10px;
        font-size: 16px;
        border-radius: 8px;
        border: 1px solid #ccc;
    }

    #sendBtn {
        padding: 10px 20px;
        background-color: #007bff;
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
    }

    #sendBtn:hover {
        background-color: #0056b3;
    }
</style>

<div class="page-wrapper">
    <div class="container-fluid">
        <div class="chat-container">
            <h3>💬 Gemini AI Chatbot</h3>
            <div class="chat-box" id="chatBox"></div>
            <div class="input-group">
                <input type="text" id="promptInput" placeholder="Type your message here..." />
                <button id="sendBtn">Send</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    function escapeHtml(text) {
        return $('<div/>').text(text).html();
    }

    $('#sendBtn').on('click', function () {
        let prompt = $('#promptInput').val().trim();
        if (prompt === '') return;

        $('#chatBox').append('<div class="user-msg"><div class="chat-bubble">' + escapeHtml(prompt) + '</div></div>');
        $('#promptInput').val('');

        $.ajax({
            url: 'gemini-api.php',
            method: 'POST',
            data: { prompt: prompt },
            success: function (response) {
                $('#chatBox').append('<div class="bot-msg"><div class="chat-bubble">' + escapeHtml(response) + '</div></div>');
                $('#chatBox').scrollTop($('#chatBox')[0].scrollHeight);
            },
            error: function (xhr, status, error) {
                $('#chatBox').append('<div class="bot-msg"><div class="chat-bubble">Error processing request.</div></div>');
            }
        });
    });

    $('#promptInput').on('keypress', function (e) {
        if (e.which === 13) {
            $('#sendBtn').click();
        }
    });
</script>

<?php include('./constant/layout/footer.php'); ?>
