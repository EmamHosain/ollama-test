/* =============================================
   NeuralChat – main.js
   ============================================= */

(function () {
    "use strict";

    // ---------- State ----------
    const state = {
        theme: "dark",
        sidebarOpen: false,
        modelDropdownOpen: false,
        isTyping: false,
        messages: [],
        chatStarted: false,
    };

    // ---------- DOM Refs ----------
    const sidebar = document.getElementById("sidebar");
    const sidebarToggle = document.getElementById("sidebarToggle");
    const sidebarClose = document.getElementById("sidebarClose");
    const sidebarOverlay = document.getElementById("sidebarOverlay");
    const themeToggle = document.getElementById("themeToggle");
    const themeIcon = document.getElementById("themeIcon");
    const themeLabel = document.getElementById("themeLabel");
    const modelSelector = document.getElementById("modelSelector");
    const modelDropdown = document.getElementById("modelDropdown");
    const selectedModel = document.getElementById("selectedModel");
    const newChatBtn = document.getElementById("newChatBtn");
    const welcomeScreen = document.getElementById("welcomeScreen");
    const messagesWrapper = document.getElementById("messagesWrapper");
    const messagesEl = document.getElementById("messages");
    const messageInput = document.getElementById("messageInput");
    const sendBtn = document.getElementById("sendBtn");
    const suggestionCards = document.querySelectorAll(".suggestion-card");
    const historyItems = document.querySelectorAll(".history-item");
    const chatContainer = document.getElementById("chatContainer");

    // ---------- AJAX Config ----------
    // Point this to your backend endpoint that accepts POST { message, model, history }
    // and returns JSON { reply: "..." }
    const AJAX_ENDPOINT = "/chat"; // ← change to your server URL

    // Current XHR reference — kept so we can abort if user resets chat mid-request
    let currentXHR = null;

    // ---------- Theme ----------
    function setTheme(theme) {
        state.theme = theme;
        document.documentElement.setAttribute("data-theme", theme);
        if (theme === "dark") {
            themeIcon.className = "bi bi-moon-stars-fill";
            themeLabel.textContent = "Dark mode";
        } else {
            themeIcon.className = "bi bi-sun-fill";
            themeLabel.textContent = "Light mode";
        }
        localStorage.setItem("nc-theme", theme);
    }

    themeToggle.addEventListener("click", () => {
        setTheme(state.theme === "dark" ? "light" : "dark");
    });

    // Load saved theme
    const savedTheme = localStorage.getItem("nc-theme");
    if (savedTheme) setTheme(savedTheme);

    // ---------- Sidebar ----------
    function openSidebar() {
        state.sidebarOpen = true;
        sidebar.classList.add("open");
        sidebarOverlay.classList.add("active");
    }

    function closeSidebar() {
        state.sidebarOpen = false;
        sidebar.classList.remove("open");
        sidebarOverlay.classList.remove("active");
    }

    sidebarToggle.addEventListener("click", () => {
        state.sidebarOpen ? closeSidebar() : openSidebar();
    });

    if (sidebarClose) sidebarClose.addEventListener("click", closeSidebar);
    sidebarOverlay.addEventListener("click", closeSidebar);

    // ---------- Model Dropdown ----------
    function closeDropdown() {
        state.modelDropdownOpen = false;
        modelDropdown.classList.remove("show");
        modelSelector.classList.remove("open");
    }

    modelSelector.addEventListener("click", (e) => {
        e.stopPropagation();
        state.modelDropdownOpen = !state.modelDropdownOpen;
        modelDropdown.classList.toggle("show", state.modelDropdownOpen);
        modelSelector.classList.toggle("open", state.modelDropdownOpen);
    });

    modelDropdown.querySelectorAll(".model-option").forEach((opt) => {
        opt.addEventListener("click", (e) => {
            e.stopPropagation();
            modelDropdown.querySelectorAll(".model-option").forEach((o) => {
                o.classList.remove("active");
                o.querySelector("i") && o.querySelector("i").remove();
            });
            opt.classList.add("active");
            const check = document.createElement("i");
            check.className = "bi bi-check2";
            opt.appendChild(check);
            selectedModel.textContent = opt.dataset.model;
            closeDropdown();
        });
    });

    document.addEventListener("click", closeDropdown);

    // ---------- Auto-resize textarea ----------
    messageInput.addEventListener("input", () => {
        messageInput.style.height = "auto";
        messageInput.style.height =
            Math.min(messageInput.scrollHeight, 200) + "px";
        sendBtn.disabled = messageInput.value.trim() === "";
    });

    // ---------- Send on Enter (Shift+Enter for newline) ----------
    messageInput.addEventListener("keydown", (e) => {
        if (e.key === "Enter" && !e.shiftKey) {
            e.preventDefault();
            if (!sendBtn.disabled) sendMessage();
        }
    });

    sendBtn.addEventListener("click", sendMessage);

    // ---------- Suggestion cards ----------
    suggestionCards.forEach((card) => {
        card.addEventListener("click", () => {
            const prompt = card.dataset.prompt;
            messageInput.value = prompt;
            messageInput.style.height = "auto";
            messageInput.style.height =
                Math.min(messageInput.scrollHeight, 200) + "px";
            sendBtn.disabled = false;
            sendMessage();
        });
    });

    // ---------- New Chat ----------
    newChatBtn.addEventListener("click", resetChat);

    function resetChat() {
        // Abort any in-flight request so stale responses don't land
        if (currentXHR) {
            // fetch AbortController
            if (typeof currentXHR.abort === "function") currentXHR.abort();
            currentXHR = null;
        }

        state.messages = [];
        state.chatStarted = false;
        state.isTyping = false;
        messagesEl.innerHTML = "";
        messagesWrapper.style.display = "none";
        welcomeScreen.style.display = "flex";
        messageInput.value = "";
        messageInput.style.height = "auto";
        sendBtn.disabled = true;

        // Update history items
        historyItems.forEach((item) => item.classList.remove("active"));
        historyItems[0] && historyItems[0].classList.add("active");
    }

    // ---------- History items ----------
    historyItems.forEach((item, i) => {
        item.addEventListener("click", () => {
            historyItems.forEach((h) => h.classList.remove("active"));
            item.classList.add("active");
            if (window.innerWidth < 992) closeSidebar();
            if (i > 0) {
                // Simulate loading a past conversation
                resetChat();
                setTimeout(() => {
                    const fakeUserMsg = item.querySelector("span").textContent;
                    startChat();
                    appendMessage("user", fakeUserMsg);
                    showTyping();
                    setTimeout(() => {
                        removeTyping();
                        appendMessage("ai", getAIResponse(fakeUserMsg));
                    }, 1200);
                }, 100);
            }
        });
    });

    // ---------- Message Rendering ----------
    function startChat() {
        if (!state.chatStarted) {
            state.chatStarted = true;
            welcomeScreen.style.display = "none";
            messagesWrapper.style.display = "block";
        }
    }

    function appendMessage(role, content) {
        state.messages.push({ role, content });

        const msgEl = document.createElement("div");
        msgEl.className = `message ${role}`;

        if (role === "user") {
            msgEl.innerHTML = `
        <div class="bubble">${escapeHTML(content).replace(/\n/g, "<br>")}</div>
        <div class="message-actions">
          <button class="action-btn" title="Copy" onclick="copyText(this, ${JSON.stringify(content)})"><i class="bi bi-clipboard"></i></button>
          <button class="action-btn" title="Edit"><i class="bi bi-pencil"></i></button>
        </div>
      `;
        } else {
            const formatted = formatAIContent(content);
            msgEl.innerHTML = `
        <div class="message-inner">
          <div class="ai-avatar"><i class="bi bi-stars"></i></div>
          <div class="bubble">${formatted}</div>
        </div>
        <div class="message-actions">
          <button class="action-btn" title="Copy" onclick="copyText(this, ${JSON.stringify(content)})"><i class="bi bi-clipboard"></i></button>
          <button class="action-btn" title="Thumbs up"><i class="bi bi-hand-thumbs-up"></i></button>
          <button class="action-btn" title="Thumbs down"><i class="bi bi-hand-thumbs-down"></i></button>
          <button class="action-btn" title="Regenerate"><i class="bi bi-arrow-clockwise"></i></button>
        </div>
      `;
        }

        messagesEl.appendChild(msgEl);
        scrollToBottom();
        return msgEl;
    }

    function formatAIContent(text) {
        // Bold
        text = text.replace(/\*\*(.+?)\*\*/g, "<strong>$1</strong>");
        // Italic
        text = text.replace(/\*(.+?)\*/g, "<em>$1</em>");
        // Code block
        text = text.replace(/```(\w*)\n?([\s\S]*?)```/g, (_, lang, code) => {
            return `<div style="margin:10px 0;background:var(--bg-primary);border:1px solid var(--border-color);border-radius:10px;overflow:hidden;">
        <div style="padding:6px 12px;border-bottom:1px solid var(--border-color);font-size:11px;color:var(--text-muted);font-family:monospace;">${lang || "code"}</div>
        <pre style="margin:0;padding:12px;overflow-x:auto;font-size:13px;line-height:1.6;color:var(--text-ai-msg);font-family:'DM Mono','Fira Code',monospace;"><code>${escapeHTML(code.trim())}</code></pre>
      </div>`;
        });
        // Inline code
        text = text.replace(
            /`(.+?)`/g,
            `<code style="background:var(--bg-primary);padding:2px 6px;border-radius:5px;font-size:13px;font-family:monospace;color:var(--accent);">$1</code>`,
        );
        // Newlines
        text = text.replace(/\n/g, "<br>");
        return text;
    }

    function escapeHTML(str) {
        return str
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;");
    }

    function showTyping() {
        state.isTyping = true;
        const typingEl = document.createElement("div");
        typingEl.className = "message ai typing-indicator";
        typingEl.id = "typingIndicator";
        typingEl.innerHTML = `
      <div class="message-inner">
        <div class="ai-avatar"><i class="bi bi-stars"></i></div>
        <div class="bubble">
          <div class="typing-dot"></div>
          <div class="typing-dot"></div>
          <div class="typing-dot"></div>
        </div>
      </div>
    `;
        messagesEl.appendChild(typingEl);
        scrollToBottom();
    }

    function removeTyping() {
        state.isTyping = false;
        const indicator = document.getElementById("typingIndicator");
        if (indicator) indicator.remove();
    }

    function scrollToBottom() {
        chatContainer.scrollTo({
            top: chatContainer.scrollHeight,
            behavior: "smooth",
        });
    }

    // ---------- Send Message via AJAX ----------
    async function sendMessage() {
        const content = messageInput.value.trim();
        if (!content || state.isTyping) return;

        startChat();

        // Clear & lock the input while waiting
        messageInput.value = "";
        messageInput.style.height = "auto";
        sendBtn.disabled = true;

        // Show the user's own message immediately
        appendMessage("user", content);

        // Show the animated typing indicator
        showTyping();

        // Build the payload sent to your backend
        const payload = {
            message: content,
            model: selectedModel.textContent.trim(),
            // Send full conversation history so the server has context
            history: state.messages.slice(0, -1).map((m) => ({
                role: m.role === "ai" ? "assistant" : "user",
                content: m.content,
            })),
        };

        // ── Option A: Fetch API (modern, recommended) ──────────────────────────
        //
        // Your backend must return JSON: { "reply": "AI response text" }
        // On error it can return:        { "error": "something went wrong" }
        //
        currentXHR = new AbortController();

        await fetch(AJAX_ENDPOINT, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                // Add auth headers here if needed, e.g.:
                // "Authorization": "Bearer " + YOUR_TOKEN,
                // "X-CSRFToken": getCookie("csrftoken"), // Django CSRF
            },
            body: JSON.stringify(payload),
            signal: currentXHR.signal, // lets us abort on resetChat()
        })
            .then(async (res) => {
                if (!res.ok) {
                    // HTTP-level error (4xx / 5xx)
                    throw new Error(
                        `Server responded with ${res.status} ${res.statusText}`,
                    );
                }
                let data = await res.json();

                removeTyping();

                if (data.error) {
                    // Application-level error returned by your API
                    appendError(data.error);
                    return;
                }

                const reply = data.response || "";
                if (!reply) throw new Error("Empty response from server.");

                appendMessage("ai", reply);

                // Track in sidebar history only for the first exchange
                if (state.messages.length <= 2) addToHistory(content);
            })

            .catch((err) => {
                if (err.name === "AbortError") return; // user reset chat — silently ignore
                removeTyping();
                appendError("Network error: " + err.message);
                console.error("[NeuralChat] AJAX error:", err);
            })
            .finally(() => {
                currentXHR = null;
                sendBtn.disabled = messageInput.value.trim() === "";
            });

        // ── Option B: jQuery $.ajax (uncomment to use instead of fetch) ────────
        //
        // Requires jQuery loaded in index.html before main.js.
        // Add this to <head>:
        //   <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        //
        // currentXHR = $.ajax({
        //   url: AJAX_ENDPOINT,
        //   method: "POST",
        //   contentType: "application/json",
        //   dataType: "json",
        //   data: JSON.stringify(payload),
        //   // headers: { "Authorization": "Bearer " + YOUR_TOKEN },
        //   success: function (data) {
        //     removeTyping();
        //     if (data.error) { appendError(data.error); return; }
        //     const reply = data.reply || data.message || data.text || "";
        //     appendMessage("ai", reply);
        //     if (state.messages.length <= 2) addToHistory(content);
        //   },
        //   error: function (xhr, status, err) {
        //     if (status === "abort") return;
        //     removeTyping();
        //     appendError("Request failed: " + (xhr.responseJSON?.error || err));
        //     console.error("[NeuralChat] jQuery AJAX error:", xhr.responseText);
        //   },
        //   complete: function () {
        //     currentXHR = null;
        //     sendBtn.disabled = messageInput.value.trim() === "";
        //   },
        // });
    }

    // Show an inline error bubble in the chat
    function appendError(msg) {
        const errEl = document.createElement("div");
        errEl.className = "message ai";
        errEl.innerHTML = `
      <div class="message-inner">
        <div class="ai-avatar" style="background:linear-gradient(135deg,#ef4444,#b91c1c);">
          <i class="bi bi-exclamation-triangle"></i>
        </div>
        <div class="bubble" style="border-color:#ef444455;color:#fca5a5;">
          <strong>Error:</strong> ${escapeHTML(msg)}
          <br><small style="opacity:.7">Check the console for details.</small>
        </div>
      </div>`;
        messagesEl.appendChild(errEl);
        scrollToBottom();
    }

    function addToHistory(text) {
        const truncated = text.length > 30 ? text.slice(0, 30) + "…" : text;
        const newItem = document.createElement("div");
        newItem.className = "history-item active";
        newItem.innerHTML = `<i class="bi bi-chat-text"></i><span>${escapeHTML(truncated)}</span>`;

        // Deactivate all others
        document
            .querySelectorAll(".history-item")
            .forEach((h) => h.classList.remove("active"));

        const chatHistory = document.getElementById("chatHistory");
        chatHistory.insertBefore(newItem, chatHistory.firstChild);

        newItem.addEventListener("click", () => {
            document
                .querySelectorAll(".history-item")
                .forEach((h) => h.classList.remove("active"));
            newItem.classList.add("active");
            if (window.innerWidth < 992) closeSidebar();
        });
    }

    // ---------- Copy to Clipboard (global for inline onclick) ----------
    window.copyText = function (btn, text) {
        navigator.clipboard.writeText(text).then(() => {
            const icon = btn.querySelector("i");
            icon.className = "bi bi-check2";
            btn.title = "Copied!";
            setTimeout(() => {
                icon.className = "bi bi-clipboard";
                btn.title = "Copy";
            }, 2000);
        });
    };

    // ---------- Initial focus ----------
    messageInput.focus();
})();
