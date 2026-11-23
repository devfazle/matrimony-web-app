/*
========================================================================
   BOOTSTRAP 5 ADMIN TEMPLATE - SPARK ADMIN
   CHAT APPLICATION CONTROLLER
   Developed with premium UI/UX standards
   apps-chat.js — Handles real-time chat UI interactions, message rendering,
   and contact list switching for the Chat application page.

   Template Name: Spark Admin
   Version: 1.0
   Author: Spark Admin Team
   Email: hello.sparkadmin@gmail.com
   URL: https://sparkadmin.web.id
========================================================================
*/

document.addEventListener('DOMContentLoaded', function () {
    const chatSearchInput = document.getElementById('chat-contact-search');
    const contactItems = document.querySelectorAll('.chat-contact-item');
    const chatComposerInput = document.getElementById('chat-composer-input');
    const btnSendMessage = document.getElementById('btn-send-message');
    const chatMessagesBody = document.getElementById('chat-messages-body');
    const activeUserName = document.getElementById('active-user-name');
    const activeUserStatus = document.getElementById('active-user-status');
    const activeUserAvatar = document.getElementById('active-user-avatar');

    // 1. Real-time Contact Search Filter
    if (chatSearchInput) {
        chatSearchInput.addEventListener('input', function (e) {
            const query = e.target.value.toLowerCase().trim();
            contactItems.forEach(item => {
                const name = item.querySelector('.chat-contact-name')?.textContent.toLowerCase() || '';
                const msg = item.querySelector('.chat-last-msg')?.textContent.toLowerCase() || '';
                if (name.includes(query) || msg.includes(query)) {
                    item.classList.remove('d-none');
                } else {
                    item.classList.add('d-none');
                }
            });
        });
    }

    // 2. Contact Item Selection & Active Room Switch
    contactItems.forEach(item => {
        item.addEventListener('click', function (e) {
            e.preventDefault();
            contactItems.forEach(i => i.classList.remove('active'));
            this.classList.add('active');

            const name = this.querySelector('.chat-contact-name')?.textContent || 'User';
            const avatarSrc = this.querySelector('.chat-contact-avatar')?.src || 'assets/images/avatar.png';
            const statusType = this.getAttribute('data-status') || 'online';
            const statusText = this.getAttribute('data-status-text') || 'Online';
            const activeStatusDot = document.getElementById('active-user-status-dot');

            let statusColorClass = 'text-success';
            if (statusType === 'away') {
                statusColorClass = 'text-warning';
            } else if (statusType === 'busy') {
                statusColorClass = 'text-danger';
            } else if (statusType === 'offline') {
                statusColorClass = 'text-secondary';
            }

            if (activeUserName) activeUserName.textContent = name;
            if (activeUserAvatar) activeUserAvatar.src = avatarSrc;
            if (activeUserStatus) {
                activeUserStatus.className = `fw-semibold ${statusColorClass}`;
                activeUserStatus.innerHTML = `<i class="bi bi-circle-fill small me-1"></i> ${statusText}`;
            }
            if (activeStatusDot) {
                activeStatusDot.className = `chat-avatar-status ${statusType}`;
            }
        });
    });

    // 3. Send Message Functionality
    function sendMessage() {
        if (!chatComposerInput || !chatMessagesBody) return;
        const text = chatComposerInput.value.trim();
        if (!text) return;

        const now = new Date();
        const timeStr = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

        // Build outgoing bubble HTML
        const outgoingHTML = `
            <div class="chat-message-row outgoing mb-3">
                <div class="chat-bubble outgoing">
                    <p class="mb-0">${escapeHTML(text)}</p>
                    <div class="chat-meta-info">
                        <span>${timeStr}</span>
                        <i class="bi bi-check2-all check-read ms-1"></i>
                    </div>
                </div>
            </div>
        `;

        chatMessagesBody.insertAdjacentHTML('beforeend', outgoingHTML);
        chatComposerInput.value = '';
        scrollToBottom();

        // Simulate typing and automated reply
        simulateAutoReply();
    }

    function simulateAutoReply() {
        const typingHTML = `
            <div class="chat-message-row incoming mb-3" id="temp-typing">
                <div class="typing-indicator-bubble">
                    <span class="typing-dot"></span>
                    <span class="typing-dot"></span>
                    <span class="typing-dot"></span>
                </div>
            </div>
        `;

        setTimeout(() => {
            if (chatMessagesBody) {
                chatMessagesBody.insertAdjacentHTML('beforeend', typingHTML);
                scrollToBottom();
            }
        }, 600);

        setTimeout(() => {
            const typingElem = document.getElementById('temp-typing');
            if (typingElem) typingElem.remove();

            const now = new Date();
            const timeStr = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            const replyHTML = `
                <div class="chat-message-row incoming mb-3">
                    <img src="assets/images/avatar.png" class="rounded-circle me-2 flex-shrink-0" width="32" height="32" alt="Avatar">
                    <div class="chat-bubble incoming">
                        <p class="mb-0">Got it! I will review the changes and get back to you shortly.</p>
                        <div class="chat-meta-info text-start">
                            <span>${timeStr}</span>
                        </div>
                    </div>
                </div>
            `;
            if (chatMessagesBody) {
                chatMessagesBody.insertAdjacentHTML('beforeend', replyHTML);
                scrollToBottom();
            }
        }, 2200);
    }

    function scrollToBottom() {
        if (chatMessagesBody) {
            chatMessagesBody.scrollTop = chatMessagesBody.scrollHeight;
        }
    }

    function escapeHTML(str) {
        return str.replace(/[&<>'"]/g, 
            tag => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;' }[tag] || tag)
        );
    }

    if (btnSendMessage) {
        btnSendMessage.addEventListener('click', sendMessage);
    }

    if (chatComposerInput) {
        chatComposerInput.addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                sendMessage();
            }
        });
    }

    // Scroll to bottom on initial load
    scrollToBottom();
});
