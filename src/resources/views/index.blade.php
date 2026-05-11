<!DOCTYPE html>
<html lang="en" data-theme="dark">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>NeuralChat</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="brand">
                <div class="brand-icon"><i class="bi bi-stars"></i></div>
                <span class="brand-name">NeuralChat</span>
            </div>
            <button class="sidebar-close-btn d-lg-none" id="sidebarClose">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <button class="new-chat-btn" id="newChatBtn">
            <i class="bi bi-plus-lg"></i>
            New conversation
        </button>

        <div class="sidebar-section-label">Recent</div>
        <div class="chat-history" id="chatHistory">

            
            <div class="history-item active">
                <i class="bi bi-chat-text"></i>
                <span>Getting started</span>
            </div>
            
        </div>

        <div class="sidebar-footer">
            <button class="theme-toggle" id="themeToggle" title="Toggle theme">
                <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
                <span id="themeLabel">Dark mode</span>
            </button>
            <div class="user-profile">
                <div class="avatar">JD</div>
                <div class="user-info">
                    <div class="user-name">John Doe</div>
                    <div class="user-plan">Free plan</div>
                </div>
                <button class="user-menu-btn"><i class="bi bi-three-dots"></i></button>
            </div>
        </div>
    </div>

    <!-- Overlay for mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">

        <!-- Top bar -->
        <div class="topbar">
            <button class="topbar-btn" id="sidebarToggle">
                <i class="bi bi-layout-sidebar"></i>
            </button>
            <div class="model-selector" id="modelSelector">
                <i class="bi bi-stars"></i>
                <span id="selectedModel">gemma2:2b</span>

                <i class="bi bi-chevron-down chevron-icon"></i>
                <div class="model-dropdown" id="modelDropdown">

                    <div class="model-option active" data-model="gemma2:2b">
                        <div class="model-info">
                            <span class="model-title">gemma2:2b</span>
                            <span class="model-desc">Most capable, best for light tasks</span>
                        </div>
                        <i class="bi bi-check2"></i>
                    </div>

            
                </div>
            </div>
            <div class="topbar-actions">
                <button class="topbar-btn" title="Share"><i class="bi bi-share"></i></button>
            </div>
        </div>

        <!-- Chat area -->
        <div class="chat-container" id="chatContainer">

            <!-- Welcome state -->
            <div class="welcome-screen" id="welcomeScreen">
                <div class="welcome-icon"><i class="bi bi-stars"></i></div>
                <h1 class="welcome-title">What can I help with?</h1>
                <p class="welcome-sub">Ask me anything — I'm here to think, create, and explore with you.</p>
                <div class="suggestion-grid">
                  
                    <button class="suggestion-card" data-prompt="Write a short poem about the ocean at midnight">
                        <i class="bi bi-lightbulb"></i>
                        <span>Write a poem about the ocean</span>
                    </button>
                    
                    <button class="suggestion-card"
                        data-prompt="What services does VisualiWeb offer and how can they benefit my business?">
                        <i class="bi bi-lightbulb"></i>
                        <span>Services of VisualiWeb</span>
                    </button>


                    <button class="suggestion-card" data-prompt="Tell me about VisaliWeb">
                        <i class="bi bi-lightbulb"></i>
                        <span>About VisaliWeb</span>
                    </button>
                </div>
            </div>

            <!-- Messages -->
            <div class="messages-wrapper" id="messagesWrapper" style="display:none;">
                <div class="messages" id="messages"></div>
            </div>

        </div>

        <!-- Input area -->
        <div class="input-area">
            <div class="input-box">
                <div class="input-tools">
                    <button class="input-tool-btn" title="Attach file"><i class="bi bi-paperclip"></i></button>
                </div>
                <textarea id="messageInput" class="message-input" placeholder="Message NeuralChat..." rows="1"></textarea>
                <div class="input-actions">
                    <button class="send-btn" id="sendBtn" disabled>
                        <i class="bi bi-arrow-up"></i>
                    </button>
                </div>
            </div>
            <p class="input-disclaimer">NeuralChat can make mistakes. Verify important information.</p>
        </div>

    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>

</html>
