<?php
include 'header.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo "<script>window.location.href='login.php';</script>";
    exit();
}

$chat_user_id = isset($_GET['user_id']) ? $_GET['user_id'] : 0;
if ($chat_user_id == 0) {
    echo "<script>window.location.href='admin_chats.php';</script>";
    exit();
}

// Get user details
$u_res = $conn->query("SELECT * FROM users WHERE id = $chat_user_id");
$chat_user = $u_res->fetch_assoc();
$initial = strtoupper(substr($chat_user['fullname'], 0, 1));
?>

<style>
/* Chat bubble animations */
@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}
@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}
.message-left {
    animation: slideInLeft 0.3s ease-out;
}
.message-right {
    animation: slideInRight 0.3s ease-out;
}
</style>

<div class="animate-fade-in max-w-5xl mx-auto">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="admin_chats.php" class="inline-flex items-center text-purple-600 hover:text-purple-700 font-medium transition-colors space-x-2">
            <i class="fas fa-arrow-left"></i>
            <span>กลับไปรายการแชท</span>
        </a>
    </div>

    <!-- Chat Container -->
    <div class="bg-white rounded-2xl shadow-2xl overflow-hidden border border-purple-100">
        <!-- Chat Header -->
        <div class="bg-gradient-to-r from-gray-800 to-gray-900 px-6 py-5 relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-r from-purple-600/20 to-pink-600/20"></div>
            <div class="relative z-10 flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <div class="w-14 h-14 bg-gradient-to-br from-purple-400 to-pink-400 rounded-full flex items-center justify-center text-white font-bold text-xl shadow-lg">
                            <?php echo $initial; ?>
                        </div>
                        <div class="absolute bottom-0 right-0 w-4 h-4 bg-green-400 border-2 border-gray-800 rounded-full animate-pulse"></div>
                    </div>
                    <div>
                        <h6 class="text-xl font-bold text-white"><?php echo $chat_user['fullname']; ?></h6>
                        <p class="text-gray-300 text-sm flex items-center">
                            <i class="fas fa-user-circle mr-1"></i>
                            <?php echo $chat_user['username']; ?>
                        </p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-white/80 text-sm">
                        <i class="fas fa-shield-alt mr-1"></i>
                        Admin Mode
                    </div>
                </div>
            </div>
        </div>

        <!-- Chat Messages Area -->
        <div class="p-6 bg-gradient-to-b from-gray-50 to-white">
            <div id="chat-box" class="h-[500px] overflow-y-auto bg-white/80 backdrop-blur-sm p-6 rounded-xl border border-gray-200 mb-4 scroll-smooth">
                <!-- Messages will load here -->
                <div class="flex justify-center items-center h-full text-gray-400">
                    <div class="text-center">
                        <i class="fas fa-comments text-5xl mb-3 opacity-50"></i>
                        <p>กำลังโหลดข้อความ...</p>
                    </div>
                </div>
            </div>
            
            <!-- Message Input -->
            <form id="chat-form" onsubmit="return false;" class="relative">
                <div class="flex gap-3">
                    <input type="text" id="message" 
                           class="flex-1 px-6 py-4 bg-white border-2 border-gray-300 rounded-2xl focus:outline-none focus:border-gray-800 focus:ring-4 focus:ring-gray-200 transition-all text-gray-800 placeholder-gray-400" 
                           placeholder="พิมพ์ข้อความตอบกลับ..." 
                           required>
                    <button type="submit" onclick="sendMessage()"
                            class="px-8 py-4 bg-gradient-to-r from-gray-800 to-gray-900 text-white font-bold rounded-2xl hover:shadow-2xl hover:shadow-gray-500/50 transform hover:scale-[1.02] transition-all duration-200 flex items-center space-x-2">
                        <i class="fas fa-paper-plane"></i>
                        <span>ส่ง</span>
                    </button>
                </div>
                <p class="text-xs text-gray-500 mt-2 ml-2">
                    <i class="fas fa-info-circle mr-1"></i>
                    กด Enter เพื่อส่งข้อความ
                </p>
            </form>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white rounded-xl p-4 shadow-md border border-gray-200">
            <div class="flex items-center space-x-3">
                <div class="p-3 bg-purple-100 rounded-lg">
                    <i class="fas fa-user text-purple-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500">ผู้ใช้</p>
                    <p class="text-sm font-semibold text-gray-800"><?php echo $chat_user['fullname']; ?></p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl p-4 shadow-md border border-gray-200">
            <div class="flex items-center space-x-3">
                <div class="p-3 bg-green-100 rounded-lg">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500">สถานะ</p>
                    <p class="text-sm font-semibold text-green-600">กำลังให้บริการ</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const chatUserId = <?php echo $chat_user_id; ?>;
const currentUserId = <?php echo $_SESSION['user_id']; ?>;

function loadMessages() {
    $.getJSON('fetch_messages.php?user_id=' + chatUserId, function(data) {
        let html = '';
        if (data.length === 0) {
            html = `<div class="flex justify-center items-center h-full text-gray-400">
                        <div class="text-center">
                            <i class="fas fa-comment-dots text-5xl mb-3 opacity-50"></i>
                            <p class="text-lg font-medium">ยังไม่มีข้อความ</p>
                            <p class="text-sm">เริ่มต้นการสนทนาด้านล่าง</p>
                        </div>
                    </div>`;
        } else {
            data.forEach((msg, index) => {
                if (msg.sender_id == currentUserId) {
                    // Admin (My) message
                    html += `<div class="flex justify-end mb-4 message-right" style="animation-delay: ${index * 0.05}s;">
                                <div class="max-w-[75%]">
                                    <div class="bg-gradient-to-r from-gray-800 to-gray-900 text-white rounded-2xl rounded-tr-sm px-5 py-3 shadow-lg">
                                        <p class="text-sm leading-relaxed">${msg.message}</p>
                                    </div>
                                    <div class="flex items-center justify-end mt-1 space-x-2">
                                        <span class="text-xs text-gray-400">${msg.created_at}</span>
                                        <i class="fas fa-check-double text-gray-400 text-xs"></i>
                                    </div>
                                </div>
                             </div>`;
                } else {
                    // User message
                    html += `<div class="flex justify-start mb-4 message-left" style="animation-delay: ${index * 0.05}s;">
                                <div class="max-w-[75%]">
                                    <div class="flex items-center space-x-2 mb-1">
                                        <div class="w-6 h-6 bg-gradient-to-br from-purple-400 to-pink-400 rounded-full flex items-center justify-center">
                                            <span class="text-white text-xs font-bold"><?php echo $initial; ?></span>
                                        </div>
                                        <span class="text-xs font-semibold text-gray-600">${msg.sender_name}</span>
                                    </div>
                                    <div class="bg-white border-2 border-gray-200 text-gray-800 rounded-2xl rounded-tl-sm px-5 py-3 shadow-md">
                                        <p class="text-sm leading-relaxed">${msg.message}</p>
                                    </div>
                                    <div class="mt-1 ml-8">
                                        <span class="text-xs text-gray-400">${msg.created_at}</span>
                                    </div>
                                </div>
                             </div>`;
                }
            });
        }
        $('#chat-box').html(html);
        // Auto scroll to bottom
        $('#chat-box').scrollTop($('#chat-box')[0].scrollHeight);
    });
}

function sendMessage() {
    const msg = $('#message').val();
    if (!msg) return;
    
    // Show sending animation
    const sendBtn = $('button[type="submit"]');
    sendBtn.html('<i class="fas fa-spinner fa-spin"></i> <span>กำลังส่ง...</span>');
    sendBtn.prop('disabled', true);
    
    $.post('send_message.php', {
        user_id: chatUserId, // Conversation Owner
        message: msg
    }, function() {
        $('#message').val('');
        loadMessages();
        // Reset button
        sendBtn.html('<i class="fas fa-paper-plane"></i> <span>ส่ง</span>');
        sendBtn.prop('disabled', false);
        $('#message').focus();
        setTimeout(() => $('#chat-box').scrollTop($('#chat-box')[0].scrollHeight + 100), 200);
    });
}

// Allow Enter key to send
$('#message').keypress(function(e) {
    if (e.which == 13) {
        sendMessage();
        return false;
    }
});

$(document).ready(function(){
    loadMessages();
    setInterval(loadMessages, 3000);
    $('#message').focus();
});
</script>

<?php include 'footer.php'; ?>
