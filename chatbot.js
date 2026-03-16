// Gary's Tech Hub - AI Chatbot Widget
(function () {
    const KNOWLEDGE = {
        services: {
            keywords: ['service', 'what do you do', 'what can you', 'help with', 'offer', 'repair'],
            response: "We offer a range of tech services:\n\n📱 **Phone Repairs** — screens, batteries, water damage, charging ports\n💻 **Computer Repairs** — virus removal, upgrades, data recovery, OS install\n📡 **Broadband Setup** — home networks, mesh WiFi, troubleshooting\n🤖 **AI Solutions** — smart home, AI assistants, automation\n⚡ **Emergency Express** — same-day repairs within 1 hour\n\nWould you like pricing info or to book a repair?"
        },
        phone: {
            keywords: ['phone', 'iphone', 'samsung', 'screen', 'battery', 'mobile', 'cell', 'charging port', 'water damage'],
            response: "📱 **Phone Repair Pricing:**\n\n• Screen Replacement — from €49 (30-60 min)\n• Battery Replacement — from €39 (20-40 min)\n• Water Damage — from €69 (1-24 hrs)\n• Charging Port — from €45 (30-60 min)\n• Camera Repair — from €55 (30-60 min)\n• Speaker/Mic Fix — from €40 (30-45 min)\n\nWe repair Apple, Samsung, Google, Huawei, OnePlus & Xiaomi. All repairs include a 12-month warranty!"
        },
        computer: {
            keywords: ['computer', 'laptop', 'pc', 'mac', 'macbook', 'desktop', 'virus', 'slow', 'data recovery', 'upgrade'],
            response: "💻 **Computer Repair Pricing:**\n\n• Virus & Malware Removal — from €59\n• Hardware Upgrades (RAM/SSD) — from €49 + parts\n• Data Recovery — from €79\n• OS Installation — from €69\n• Laptop Screen — from €89 + parts\n• Performance Tune-Up — from €49\n\nWe work with Mac, Windows, and Linux. Free diagnostics!"
        },
        broadband: {
            keywords: ['broadband', 'wifi', 'internet', 'network', 'mesh', 'slow internet', 'router', 'ethernet'],
            response: "📡 **Broadband & Networking:**\n\n• Home Network Setup — from €79\n• Mesh WiFi System — from €149 + hardware\n• WiFi Optimisation — from €59\n• Troubleshooting — from €49\n• Wired Networking — custom quote\n• Small Business — custom quote\n\nWe do home visits in Killiney, Dalkey, Shankill and surrounding areas!"
        },
        ai: {
            keywords: ['ai', 'artificial intelligence', 'smart home', 'alexa', 'google home', 'chatgpt', 'automation'],
            response: "🤖 **AI Solutions:**\n\n• Smart Home Setup — from €99 (home visit included)\n• AI Assistant Config — from €79 (1-2 hr session)\n• Automation Systems — custom quote\n• AI Consultation — €59/hour\n\nWe help with Google Home, Alexa, HomeKit, ChatGPT, and more!"
        },
        pricing: {
            keywords: ['price', 'pricing', 'cost', 'how much', 'quote', 'expensive', 'cheap', 'affordable'],
            response: "💰 All our pricing is transparent with no hidden fees:\n\n• Phone repairs from €39\n• Computer repairs from €49\n• Broadband setup from €49\n• AI solutions from €59\n\n✅ **Free diagnostics** on all devices\n✅ **No fix, no fee** guarantee\n✅ **Best price guarantee** — we'll beat any written quote\n\nVisit our [Pricing page](pricing.html) for the full breakdown!"
        },
        hours: {
            keywords: ['open', 'hours', 'time', 'when', 'closed', 'sunday', 'saturday', 'weekend'],
            response: "🕐 **Opening Hours:**\n\n• Monday - Friday: 9:00 AM - 6:00 PM\n• Saturday: 9:00 AM - 5:00 PM\n• Sunday: 11:00 AM - 4:00 PM\n• Bank Holidays: Closed\n\nWalk-ins welcome! No appointment needed for most repairs."
        },
        location: {
            keywords: ['where', 'location', 'address', 'find', 'directions', 'parking', 'killiney'],
            response: "📍 **Our Location:**\n\nUnit 12, Killiney Shopping Centre\nKilliney, Co. Dublin, A96 X235\n\n🅿️ Free parking available at the shopping centre\n\n[Get Directions on Google Maps](https://maps.google.com/?q=Killiney+Shopping+Centre)"
        },
        warranty: {
            keywords: ['warranty', 'guarantee', 'break again', 'come back', 'faulty'],
            response: "🛡️ **12 Month Warranty:**\n\nAll our repairs come with a full 12-month warranty covering both parts and labour. If the same issue reoccurs, we'll fix it free of charge.\n\nWe also offer a **No Fix, No Fee** guarantee — if we can't repair it, you don't pay!"
        },
        emergency: {
            keywords: ['emergency', 'urgent', 'asap', 'rush', 'express', 'fast', 'quick', 'today', 'now'],
            response: "⚡ **Emergency Express Repair:**\n\nNeed it fixed NOW? Our express service gets your device back within 1 hour!\n\n• Available for most phone and tablet repairs\n• +€20 added to standard repair price\n• Walk in or call ahead: **(01) 123 4567**\n\nDon't wait — come straight to Unit 12, Killiney Shopping Centre!"
        },
        contact: {
            keywords: ['contact', 'call', 'phone number', 'email', 'whatsapp', 'book', 'appointment'],
            response: "📞 **Contact Us:**\n\n• Phone: **(01) 123 4567**\n• WhatsApp: [Message us](https://wa.me/353123456789)\n• Email: info@garystechhub.ie\n• In person: Unit 12, Killiney Shopping Centre\n\nOr [fill out our contact form](contact.html) and we'll get back within 30 minutes!"
        },
        greeting: {
            keywords: ['hello', 'hi', 'hey', 'howdy', 'good morning', 'good afternoon', 'good evening', 'sup'],
            response: "👋 Hello! Welcome to Gary's Tech Hub! I'm here to help with:\n\n• 📱 Phone & computer repair info\n• 💰 Pricing questions\n• 🕐 Opening hours\n• 📍 Location & directions\n• 📞 Booking a repair\n\nWhat can I help you with?"
        },
        thanks: {
            keywords: ['thank', 'thanks', 'cheers', 'appreciate', 'great', 'perfect'],
            response: "You're welcome! 😊 Is there anything else I can help you with? If you're ready to book, visit our [Contact page](contact.html) or call us at **(01) 123 4567**."
        }
    };

    const DEFAULT_RESPONSE = "I'm not sure about that, but I'd love to help! You can:\n\n• Ask about our **services** and **pricing**\n• Check our **opening hours**\n• Get **directions** to our shop\n• Learn about our **warranty**\n\nOr speak directly to our team:\n📞 **(01) 123 4567**\n💬 [WhatsApp](https://wa.me/353123456789)";

    function findBestMatch(input) {
        const lower = input.toLowerCase();
        let bestMatch = null;
        let bestScore = 0;

        for (const [key, data] of Object.entries(KNOWLEDGE)) {
            let score = 0;
            for (const keyword of data.keywords) {
                if (lower.includes(keyword)) {
                    score += keyword.length;
                }
            }
            if (score > bestScore) {
                bestScore = score;
                bestMatch = data;
            }
        }

        return bestScore > 0 ? bestMatch.response : DEFAULT_RESPONSE;
    }

    function formatMessage(text) {
        return text
            .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
            .replace(/\[(.*?)\]\((.*?)\)/g, '<a href="$2" class="text-cyan-400 underline hover:text-white" target="_blank">$1</a>')
            .replace(/\n/g, '<br>');
    }

    function createChatWidget() {
        const style = document.createElement('style');
        style.textContent = `
            #gth-chat-widget { font-family: 'Inter', sans-serif; }
            #gth-chat-widget * { box-sizing: border-box; }
            .gth-chat-btn {
                position: fixed; bottom: 24px; left: 24px; z-index: 999;
                width: 60px; height: 60px; border-radius: 50%;
                background: linear-gradient(135deg, #0066cc, #00d4ff);
                border: none; cursor: pointer; display: flex; align-items: center;
                justify-content: center; box-shadow: 0 4px 20px rgba(0,102,204,0.4);
                transition: transform 0.3s, box-shadow 0.3s;
            }
            .gth-chat-btn:hover { transform: scale(1.1); box-shadow: 0 6px 30px rgba(0,212,255,0.5); }
            .gth-chat-btn svg { width: 28px; height: 28px; fill: white; }
            .gth-chat-btn .gth-close { display: none; }
            .gth-chat-btn.open .gth-bot { display: none; }
            .gth-chat-btn.open .gth-close { display: block; }
            .gth-chat-window {
                position: fixed; bottom: 100px; left: 24px; z-index: 999;
                width: 380px; max-width: calc(100vw - 48px); height: 500px; max-height: calc(100vh - 140px);
                background: #0a0e1a; border: 1px solid rgba(0,212,255,0.3);
                border-radius: 20px; display: none; flex-direction: column;
                overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.5);
            }
            .gth-chat-window.open { display: flex; animation: gth-slide-up 0.3s ease; }
            @keyframes gth-slide-up { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
            .gth-chat-header {
                padding: 16px 20px; background: linear-gradient(135deg, #0066cc, #1e3a8a);
                display: flex; align-items: center; gap: 12px;
            }
            .gth-chat-header-icon {
                width: 40px; height: 40px; background: rgba(255,255,255,0.15);
                border-radius: 12px; display: flex; align-items: center; justify-content: center;
            }
            .gth-chat-header-icon svg { width: 22px; height: 22px; fill: white; }
            .gth-chat-header-text h4 { color: white; font-size: 16px; font-weight: 700; margin: 0; }
            .gth-chat-header-text p { color: rgba(255,255,255,0.7); font-size: 12px; margin: 2px 0 0; }
            .gth-chat-messages {
                flex: 1; overflow-y: auto; padding: 16px; display: flex;
                flex-direction: column; gap: 12px;
            }
            .gth-chat-messages::-webkit-scrollbar { width: 4px; }
            .gth-chat-messages::-webkit-scrollbar-thumb { background: rgba(0,212,255,0.3); border-radius: 2px; }
            .gth-msg {
                max-width: 85%; padding: 12px 16px; border-radius: 16px;
                font-size: 14px; line-height: 1.5; word-wrap: break-word;
            }
            .gth-msg.bot {
                background: rgba(255,255,255,0.08); color: #e5e7eb;
                align-self: flex-start; border-bottom-left-radius: 4px;
            }
            .gth-msg.user {
                background: linear-gradient(135deg, #0066cc, #00d4ff); color: white;
                align-self: flex-end; border-bottom-right-radius: 4px;
            }
            .gth-msg.bot strong { color: #00d4ff; }
            .gth-msg.typing .gth-dots { display: flex; gap: 4px; padding: 4px 0; }
            .gth-msg.typing .gth-dots span {
                width: 8px; height: 8px; background: #00d4ff; border-radius: 50%;
                animation: gth-bounce 1.4s infinite;
            }
            .gth-msg.typing .gth-dots span:nth-child(2) { animation-delay: 0.2s; }
            .gth-msg.typing .gth-dots span:nth-child(3) { animation-delay: 0.4s; }
            @keyframes gth-bounce { 0%,60%,100% { transform: translateY(0); } 30% { transform: translateY(-8px); } }
            .gth-chat-input {
                padding: 12px 16px; border-top: 1px solid rgba(255,255,255,0.1);
                display: flex; gap: 8px; background: rgba(0,0,0,0.3);
            }
            .gth-chat-input input {
                flex: 1; padding: 10px 16px; background: rgba(255,255,255,0.08);
                border: 1px solid rgba(255,255,255,0.15); border-radius: 12px;
                color: white; font-size: 14px; outline: none; font-family: inherit;
            }
            .gth-chat-input input::placeholder { color: rgba(255,255,255,0.4); }
            .gth-chat-input input:focus { border-color: #00d4ff; }
            .gth-chat-input button {
                width: 42px; height: 42px; border-radius: 12px;
                background: linear-gradient(135deg, #0066cc, #00d4ff);
                border: none; cursor: pointer; display: flex; align-items: center;
                justify-content: center; transition: transform 0.2s;
            }
            .gth-chat-input button:hover { transform: scale(1.05); }
            .gth-chat-input button svg { width: 18px; height: 18px; fill: white; }
            .gth-quick-btns { display: flex; flex-wrap: wrap; gap: 6px; padding: 0 16px 12px; }
            .gth-quick-btn {
                padding: 6px 14px; background: rgba(0,102,204,0.2);
                border: 1px solid rgba(0,212,255,0.3); border-radius: 20px;
                color: #00d4ff; font-size: 12px; cursor: pointer; font-family: inherit;
                transition: background 0.2s;
            }
            .gth-quick-btn:hover { background: rgba(0,102,204,0.4); }
            .gth-badge {
                position: absolute; top: -4px; right: -4px; width: 20px; height: 20px;
                background: #ef4444; border-radius: 50%; display: flex; align-items: center;
                justify-content: center; font-size: 11px; font-weight: 700; color: white;
                animation: gth-pop 0.3s ease;
            }
            @keyframes gth-pop { from { transform: scale(0); } to { transform: scale(1); } }
        `;
        document.head.appendChild(style);

        const widget = document.createElement('div');
        widget.id = 'gth-chat-widget';
        widget.innerHTML = `
            <button class="gth-chat-btn" id="gthChatToggle" aria-label="Open chat">
                <svg class="gth-bot" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>
                <svg class="gth-close" viewBox="0 0 24 24"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
                <span class="gth-badge" id="gthBadge">1</span>
            </button>
            <div class="gth-chat-window" id="gthChatWindow">
                <div class="gth-chat-header">
                    <div class="gth-chat-header-icon">
                        <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>
                    </div>
                    <div class="gth-chat-header-text">
                        <h4>Gary's Tech Hub</h4>
                        <p>AI Assistant — Online</p>
                    </div>
                </div>
                <div class="gth-chat-messages" id="gthMessages"></div>
                <div class="gth-quick-btns" id="gthQuickBtns">
                    <button class="gth-quick-btn" data-msg="What services do you offer?">Services</button>
                    <button class="gth-quick-btn" data-msg="What are your prices?">Pricing</button>
                    <button class="gth-quick-btn" data-msg="What are your opening hours?">Hours</button>
                    <button class="gth-quick-btn" data-msg="Where are you located?">Location</button>
                    <button class="gth-quick-btn" data-msg="I need an emergency repair">Emergency</button>
                </div>
                <div class="gth-chat-input">
                    <input type="text" id="gthInput" placeholder="Type your question..." autocomplete="off">
                    <button id="gthSend" aria-label="Send message">
                        <svg viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
                    </button>
                </div>
            </div>
        `;
        document.body.appendChild(widget);

        // Elements
        const toggle = document.getElementById('gthChatToggle');
        const chatWindow = document.getElementById('gthChatWindow');
        const messages = document.getElementById('gthMessages');
        const input = document.getElementById('gthInput');
        const sendBtn = document.getElementById('gthSend');
        const badge = document.getElementById('gthBadge');
        const quickBtns = document.getElementById('gthQuickBtns');
        let isOpen = false;

        // Toggle chat
        toggle.addEventListener('click', () => {
            isOpen = !isOpen;
            toggle.classList.toggle('open', isOpen);
            chatWindow.classList.toggle('open', isOpen);
            badge.style.display = 'none';
            if (isOpen && messages.children.length === 0) {
                addBotMessage("👋 Hi there! I'm the Gary's Tech Hub assistant. How can I help you today?\n\nTry asking about our services, pricing, or opening hours!");
            }
            if (isOpen) input.focus();
        });

        // Send message
        function send() {
            const text = input.value.trim();
            if (!text) return;
            addUserMessage(text);
            input.value = '';
            quickBtns.style.display = 'none';

            // Show typing indicator
            const typing = document.createElement('div');
            typing.className = 'gth-msg bot typing';
            typing.innerHTML = '<div class="gth-dots"><span></span><span></span><span></span></div>';
            messages.appendChild(typing);
            messages.scrollTop = messages.scrollHeight;

            setTimeout(() => {
                typing.remove();
                const response = findBestMatch(text);
                addBotMessage(response);
            }, 600 + Math.random() * 800);
        }

        sendBtn.addEventListener('click', send);
        input.addEventListener('keydown', (e) => { if (e.key === 'Enter') send(); });

        // Quick buttons
        quickBtns.addEventListener('click', (e) => {
            const btn = e.target.closest('.gth-quick-btn');
            if (btn) {
                input.value = btn.dataset.msg;
                send();
            }
        });

        function addBotMessage(text) {
            const div = document.createElement('div');
            div.className = 'gth-msg bot';
            div.innerHTML = formatMessage(text);
            messages.appendChild(div);
            messages.scrollTop = messages.scrollHeight;
        }

        function addUserMessage(text) {
            const div = document.createElement('div');
            div.className = 'gth-msg user';
            div.textContent = text;
            messages.appendChild(div);
            messages.scrollTop = messages.scrollHeight;
        }
    }

    // Init when DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', createChatWidget);
    } else {
        createChatWidget();
    }
})();
