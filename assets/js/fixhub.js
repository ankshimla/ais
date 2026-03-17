(function () {
    'use strict';

    // ===== DATA STORE (localStorage) =====
    const STORE_KEYS = {
        users: 'fixhub_users',
        currentUser: 'fixhub_currentUser',
        posts: 'fixhub_posts'
    };

    function getStore(key) {
        try { return JSON.parse(localStorage.getItem(key)) || null; } catch { return null; }
    }
    function setStore(key, val) {
        localStorage.setItem(key, JSON.stringify(val));
    }

    function getUsers() { return getStore(STORE_KEYS.users) || []; }
    function setUsers(u) { setStore(STORE_KEYS.users, u); }
    function getCurrentUser() { return getStore(STORE_KEYS.currentUser); }
    function setCurrentUser(u) { setStore(STORE_KEYS.currentUser, u); }
    function getPosts() { return getStore(STORE_KEYS.posts) || seedPosts(); }
    function setPosts(p) { setStore(STORE_KEYS.posts, p); }

    // ===== SEED DATA =====
    function seedPosts() {
        const seed = [
            {
                id: 's1', author: 'Sarah M.', avatar: 'SM', category: 'phone',
                text: 'My iPhone 14 keeps restarting randomly after the latest iOS update. Already tried a soft reset but it keeps happening. Anyone else having this issue?',
                timestamp: Date.now() - 3600000 * 2, likes: 12, likedBy: [],
                comments: [
                    { id: 'c1', author: 'TechDave', avatar: 'TD', text: 'Had the same issue! Try Settings > General > Transfer or Reset > Reset All Settings. Fixed it for me without losing data.', timestamp: Date.now() - 3600000, likes: 8, likedBy: [] },
                    { id: 'c2', author: 'FixBot AI', avatar: 'AI', text: 'This is a known issue with iOS 18.3. Apple released a patch in 18.3.1. Go to Settings > General > Software Update and install the latest version. If the problem persists, try booting into Safe Mode by holding Volume Down during restart.', timestamp: Date.now() - 1800000, likes: 15, likedBy: [], isAI: true }
                ],
                solved: true
            },
            {
                id: 's2', author: 'Mark O\'Brien', avatar: 'MO', category: 'computer',
                text: 'My laptop (Dell XPS 15) suddenly won\'t turn on. The power light flashes 3 times then goes off. Was working fine yesterday. Is this a motherboard issue?',
                timestamp: Date.now() - 7200000 * 3, likes: 7, likedBy: [],
                comments: [
                    { id: 'c3', author: 'FixBot AI', avatar: 'AI', text: '3 flashes on a Dell XPS typically indicates a RAM issue. Try this: 1) Unplug the charger and hold the power button for 30 seconds. 2) If you can access the RAM, reseat the modules. 3) Try booting with one RAM stick at a time. If none of this works, it could be a faulty RAM module that needs replacing — Gary\'s Tech Hub can diagnose this for you in-store.', timestamp: Date.now() - 7200000 * 2, likes: 10, likedBy: [], isAI: true }
                ],
                solved: false
            },
            {
                id: 's3', author: 'Lisa K.', avatar: 'LK', category: 'network',
                text: 'WiFi keeps dropping every 10-15 minutes on all devices in my house. Router is an Eir F2000. Restarting it helps for a while but then it drops again. Going mad!',
                timestamp: Date.now() - 86400000, likes: 19, likedBy: [],
                comments: [
                    { id: 'c4', author: 'NetworkNerd', avatar: 'NN', text: 'The F2000 is notorious for this. Check if the firmware is up to date — login to 192.168.1.1. Also check if the 2.4GHz and 5GHz bands are on the same name, that causes issues.', timestamp: Date.now() - 72000000, likes: 6, likedBy: [] },
                    { id: 'c5', author: 'Gary\'s Tech Hub', avatar: 'GT', text: 'We see this a lot with the Eir F2000. We offer a free broadband diagnostic — pop into Killiney Shopping Centre or call us on 01 588 1787 and we\'ll sort it out. We can also set you up with a mesh WiFi system if the router is the issue.', timestamp: Date.now() - 36000000, likes: 14, likedBy: [], isStaff: true }
                ],
                solved: false
            },
            {
                id: 's4', author: 'James C.', avatar: 'JC', category: 'security',
                text: 'I think my email has been hacked. Getting password reset emails I didn\'t request and my contacts say they\'re getting spam from my address. What do I do?',
                timestamp: Date.now() - 86400000 * 2, likes: 24, likedBy: [],
                comments: [
                    { id: 'c6', author: 'FixBot AI', avatar: 'AI', text: 'Act fast! Here\'s what to do immediately:\n\n1. Change your email password from a DIFFERENT device\n2. Enable 2-Factor Authentication (2FA)\n3. Check Settings > Forwarding to make sure no unknown forwarding rules were added\n4. Check haveibeenpwned.com to see if your email was in a data breach\n5. Scan your computer for malware\n6. Notify your contacts that you were compromised\n\nIf you need hands-on help, Gary\'s Tech Hub can do a full security audit of your accounts and devices.', timestamp: Date.now() - 86400000 * 1.5, likes: 31, likedBy: [], isAI: true }
                ],
                solved: true
            },
            {
                id: 's5', author: 'Emma D.', avatar: 'ED', category: 'software',
                text: 'Microsoft Word keeps crashing every time I try to open a specific .docx file. Other files open fine. The file has my entire thesis in it. Please help, I\'m panicking!',
                timestamp: Date.now() - 3600000 * 5, likes: 16, likedBy: [],
                comments: [
                    { id: 'c7', author: 'FixBot AI', avatar: 'AI', text: 'Don\'t panic — your file is almost certainly recoverable! Try these steps:\n\n1. Open Word > File > Open > Browse to the file > Click the arrow next to "Open" and select "Open and Repair"\n2. If that fails, try opening the file in Google Docs (upload to Google Drive)\n3. You can also try renaming the file extension to .zip, extracting it, and finding your text in the word/document.xml file\n4. Check for auto-recovery files: C:\\Users\\[name]\\AppData\\Roaming\\Microsoft\\Word\n\nIf none of this works, bring your laptop to Gary\'s Tech Hub — we have professional data recovery tools.', timestamp: Date.now() - 3600000 * 4, likes: 22, likedBy: [], isAI: true }
                ],
                solved: false
            }
        ];
        setStore(STORE_KEYS.posts, seed);
        return seed;
    }

    // ===== AI KNOWLEDGE BASE =====
    const aiKnowledge = [
        {
            keywords: ['iphone', 'restart', 'reboot', 'crash', 'ios', 'frozen', 'freeze', 'stuck'],
            response: "For iPhones that keep restarting or freezing:\n\n1. **Force restart**: Press Volume Up, then Volume Down, then hold the Side button until the Apple logo appears\n2. **Update iOS**: Settings > General > Software Update\n3. **Reset settings**: Settings > General > Transfer or Reset > Reset All Settings (won't delete data)\n4. **Check storage**: Settings > General > iPhone Storage — if nearly full, free up space\n5. **Boot in Safe Mode**: Connect to a computer and use iTunes/Finder to restore\n\nIf the problem persists after all these steps, it could be a hardware issue. Gary's Tech Hub can run a full diagnostic — call 01 588 1787 or pop into Killiney Shopping Centre."
        },
        {
            keywords: ['screen', 'cracked', 'broken', 'display', 'touch', 'unresponsive', 'shattered'],
            response: "For cracked or unresponsive screens:\n\n1. If the touch still works, **back up your data immediately** (iCloud/Google/PC)\n2. Avoid using the device with a wet cracked screen — moisture can cause further damage\n3. Apply a **screen protector over the crack** temporarily to prevent glass splinters\n4. **Don't attempt DIY repair** with cheap kits — these often cause more damage\n\nGary's Tech Hub offers professional screen replacements with genuine parts and a warranty. Same-day service available for most iPhone and Samsung models. Book at garystechhub.ie or call 01 588 1787."
        },
        {
            keywords: ['wifi', 'internet', 'broadband', 'slow', 'dropping', 'disconnect', 'router', 'network', 'no connection'],
            response: "For WiFi/broadband issues:\n\n1. **Restart your router**: Unplug for 30 seconds, then plug back in\n2. **Check for outages**: Visit your provider's status page (Eir, Virgin, Sky, etc.)\n3. **Test speed**: Use speedtest.net — if under 10Mbps, there may be a line issue\n4. **Reduce interference**: Move the router away from microwaves, baby monitors, thick walls\n5. **Change WiFi channel**: Login to router (usually 192.168.1.1) and try channels 1, 6, or 11 for 2.4GHz\n6. **Separate bands**: Give 2.4GHz and 5GHz different network names\n\nIf your WiFi is still unreliable, Gary's Tech Hub offers free broadband diagnostics and can set up mesh WiFi systems. Visit us in Killiney Shopping Centre."
        },
        {
            keywords: ['virus', 'malware', 'hack', 'hacked', 'spam', 'phishing', 'ransomware', 'security', 'suspicious'],
            response: "If you suspect a virus, hack, or security breach:\n\n1. **Disconnect from the internet** to prevent further damage\n2. **Change all passwords** from a different, clean device\n3. **Enable 2FA** on all important accounts (email, banking, social media)\n4. **Run a scan**: Use Malwarebytes (free) or Windows Defender for a full system scan\n5. **Check for unauthorized access**: Review recent login activity on Google/Apple/Microsoft accounts\n6. **Check haveibeenpwned.com** to see if your email was in a data breach\n\nFor a thorough security cleanup, Gary's Tech Hub offers full virus removal and security audits. We'll make sure your devices and accounts are locked down. Call 01 588 1787."
        },
        {
            keywords: ['slow', 'performance', 'lag', 'lagging', 'speed', 'loading', 'boot', 'startup'],
            response: "For a slow computer or device:\n\n1. **Restart it** — seriously, a fresh restart fixes many issues\n2. **Check storage**: If your drive is over 90% full, performance drops significantly\n3. **Disable startup programs**: Task Manager > Startup tab (Windows) or System Preferences > Login Items (Mac)\n4. **Clear browser cache**: This alone can free up GBs of space\n5. **Check for updates**: Outdated OS/drivers can cause slowdowns\n6. **Run disk cleanup**: Windows: type 'Disk Cleanup' in search. Mac: use OmniDiskSweeper\n7. **Consider an SSD upgrade**: If you're still on an HDD, upgrading to SSD is the single biggest speed improvement\n\nGary's Tech Hub can diagnose what's slowing your machine down and perform upgrades (RAM, SSD) on the spot. Pop into Killiney Shopping Centre."
        },
        {
            keywords: ['battery', 'charge', 'charging', 'drain', 'dying', 'power', 'percentage'],
            response: "For battery/charging problems:\n\n1. **Check battery health**: iPhone: Settings > Battery > Battery Health. Android: Settings > Battery\n2. **Calibrate**: Let the battery drain to 0%, then charge to 100% without interruption\n3. **Reduce drain**: Turn off Background App Refresh, lower brightness, disable Location Services for non-essential apps\n4. **Clean the charging port**: Use a wooden toothpick gently — lint buildup is the #1 cause of charging issues\n5. **Try a different cable/charger**: Faulty cables are very common\n6. **Check for rogue apps**: Settings > Battery to see which apps use the most power\n\nIf your battery health is below 80%, it's time for a replacement. Gary's Tech Hub does same-day battery replacements for most phones. Call 01 588 1787."
        },
        {
            keywords: ['printer', 'print', 'printing', 'scanner', 'scan', 'paper jam', 'offline'],
            response: "For printer issues:\n\n1. **Printer offline**: Remove and re-add the printer in Settings > Printers\n2. **Paper jam**: Open all trays and gently pull paper in the direction of travel\n3. **Not printing**: Clear the print queue — Services > Print Spooler > Restart\n4. **Poor quality**: Run the printer's built-in cleaning/alignment tool\n5. **WiFi printer not found**: Make sure the printer and computer are on the same network\n\nFor persistent printer problems, Gary's Tech Hub can help with setup and troubleshooting. Pop into Killiney Shopping Centre or call 01 588 1787."
        },
        {
            keywords: ['data', 'recovery', 'deleted', 'lost', 'files', 'backup', 'restore'],
            response: "For data recovery and lost files:\n\n1. **Stop using the device immediately** — continued use can overwrite deleted data\n2. **Check Recycle Bin/Trash** — recently deleted files may still be there\n3. **Check cloud backups**: iCloud, Google Drive, OneDrive, Dropbox\n4. **Check Previous Versions**: Right-click the folder > Properties > Previous Versions (Windows)\n5. **Try recovery software**: Recuva (Windows, free) or Disk Drill (Mac)\n\n**Important**: For critical data (thesis, business files, photos), DIY recovery risks permanent loss. Gary's Tech Hub has professional data recovery tools and can recover files from failed drives, corrupted USBs, and more. Bring your device in to Killiney Shopping Centre."
        },
        {
            keywords: ['email', 'outlook', 'gmail', 'mail', 'sync', 'not receiving', 'sending'],
            response: "For email problems:\n\n1. **Not receiving emails**: Check Spam/Junk folders first\n2. **Sync issues**: Remove and re-add the email account\n3. **Outlook crashes**: Try running Outlook in Safe Mode (hold Ctrl while opening)\n4. **Gmail storage full**: Delete large emails or empty Trash — Google gives 15GB free\n5. **Can't send attachments**: Most email providers limit attachments to 25MB. Use Google Drive or WeTransfer for larger files\n6. **Password issues**: Use your provider's password reset page. Enable 2FA after resetting\n\nNeed help setting up email on a new device? Gary's Tech Hub can configure email, contacts, and calendars for you. Visit us in Killiney Shopping Centre."
        },
        {
            keywords: ['laptop', 'won\'t turn on', 'no power', 'black screen', 'dead', 'not starting'],
            response: "For a laptop that won't turn on:\n\n1. **Hard reset**: Unplug charger, remove battery (if possible), hold power button 30 seconds, reconnect and try\n2. **Check the charger**: Try a different charger/outlet. Look for LED indicators on the charger\n3. **External display**: Connect to a monitor — if it works, your screen may be faulty\n4. **Listen for beeps/flashes**: Beep codes or flashing LEDs indicate specific hardware failures\n5. **RAM reseat**: If you can access RAM, remove and reseat the modules\n\nIf none of these work, it's likely a hardware issue (motherboard, power supply, or screen). Gary's Tech Hub can diagnose and repair it — bring it to Killiney Shopping Centre or call 01 588 1787."
        },
        {
            keywords: ['blue screen', 'bsod', 'error', 'crash', 'windows', 'update failed'],
            response: "For Blue Screen (BSOD) and Windows errors:\n\n1. **Note the error code** — search it online for specific fixes\n2. **Boot in Safe Mode**: Hold Shift while clicking Restart > Troubleshoot > Startup Settings\n3. **Run SFC scan**: Open Command Prompt as admin and type: sfc /scannow\n4. **Check drivers**: Device Manager > look for yellow warning icons\n5. **Undo recent changes**: System Restore to a point before the issue started\n6. **Check RAM**: Run Windows Memory Diagnostic (search in Start menu)\n\nFrequent BSODs often indicate failing hardware (RAM, SSD, or overheating). Gary's Tech Hub can run comprehensive hardware diagnostics. Visit us in Killiney Shopping Centre."
        }
    ];

    function getAIResponse(message) {
        const lower = message.toLowerCase();
        let bestMatch = null;
        let bestScore = 0;

        for (const entry of aiKnowledge) {
            let score = 0;
            for (const kw of entry.keywords) {
                if (lower.includes(kw)) score += 2;
            }
            if (score > bestScore) {
                bestScore = score;
                bestMatch = entry;
            }
        }

        if (bestMatch && bestScore >= 2) {
            return bestMatch.response;
        }

        return "I understand you're having a tech issue. Could you give me a bit more detail? For example:\n\n- What **device** are you using? (iPhone, Samsung, laptop, PC, etc.)\n- What **exactly happens** when the problem occurs?\n- When did it **start**?\n\nThe more detail you give me, the better I can help! And remember — if you'd prefer hands-on help, you can always **talk to a human** from Gary's Tech Hub by clicking the button below.";
    }

    // ===== STATE =====
    let currentCategory = 'all';
    let currentSort = 'newest';

    // ===== MOBILE MENU =====
    window.toggleMobileMenu = function () {
        const menu = document.getElementById('mobileMenu');
        menu.classList.toggle('hidden');
    };

    // ===== AUTH =====
    window.showSignup = function () {
        document.getElementById('loginForm').classList.add('hidden');
        document.getElementById('signupForm').classList.remove('hidden');
    };

    window.showLogin = function () {
        document.getElementById('signupForm').classList.add('hidden');
        document.getElementById('loginForm').classList.remove('hidden');
    };

    window.handleSignup = function () {
        const name = document.getElementById('signupName').value.trim();
        const email = document.getElementById('signupEmail').value.trim();
        const password = document.getElementById('signupPassword').value;

        if (!name || !email || !password) { alert('Please fill in all fields.'); return; }
        if (password.length < 6) { alert('Password must be at least 6 characters.'); return; }
        if (!email.includes('@')) { alert('Please enter a valid email.'); return; }

        const users = getUsers();
        if (users.find(u => u.email === email)) { alert('An account with this email already exists. Please log in.'); return; }

        const initials = name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2);
        const user = { name, email, password, avatar: initials, joinDate: Date.now() };
        users.push(user);
        setUsers(users);
        setCurrentUser(user);
        enterPlatform(user);
    };

    window.handleLogin = function () {
        const email = document.getElementById('loginEmail').value.trim();
        const password = document.getElementById('loginPassword').value;

        if (!email || !password) { alert('Please enter email and password.'); return; }

        const users = getUsers();
        const user = users.find(u => u.email === email && u.password === password);
        if (!user) { alert('Invalid email or password.'); return; }

        setCurrentUser(user);
        enterPlatform(user);
    };

    window.handleLogout = function () {
        localStorage.removeItem(STORE_KEYS.currentUser);
        document.getElementById('platform').classList.add('hidden');
        document.getElementById('siteFooter').classList.add('hidden');
        document.getElementById('authGate').classList.remove('hidden');
        // Clear form fields
        document.getElementById('loginEmail').value = '';
        document.getElementById('loginPassword').value = '';
    };

    function enterPlatform(user) {
        document.getElementById('authGate').classList.add('hidden');
        document.getElementById('platform').classList.remove('hidden');
        document.getElementById('siteFooter').classList.remove('hidden');
        document.getElementById('userName').textContent = user.name;
        document.getElementById('userAvatar').textContent = user.avatar;
        renderPosts();
        updateStats();
    }

    // ===== POSTS =====
    window.createPost = function () {
        const text = document.getElementById('newPostText').value.trim();
        const category = document.getElementById('newPostCategory').value;
        if (!text) { alert('Please describe your IT problem.'); return; }

        const user = getCurrentUser();
        const posts = getPosts();
        const post = {
            id: 'p' + Date.now(),
            author: user.name,
            avatar: user.avatar,
            category: category,
            text: text,
            timestamp: Date.now(),
            likes: 0,
            likedBy: [],
            comments: [],
            solved: false
        };
        posts.unshift(post);
        setPosts(posts);
        document.getElementById('newPostText').value = '';
        renderPosts();
        updateStats();

        // Auto AI response after a short delay
        setTimeout(() => {
            const aiResponse = getAIResponse(text);
            const updatedPosts = getPosts();
            const target = updatedPosts.find(p => p.id === post.id);
            if (target) {
                target.comments.push({
                    id: 'ai' + Date.now(),
                    author: 'FixBot AI',
                    avatar: 'AI',
                    text: aiResponse,
                    timestamp: Date.now(),
                    likes: 0,
                    likedBy: [],
                    isAI: true
                });
                setPosts(updatedPosts);
                renderPosts();
            }
        }, 1500);
    };

    function renderPosts() {
        const posts = getPosts();
        let filtered = currentCategory === 'all' ? posts : posts.filter(p => p.category === currentCategory);

        if (currentSort === 'popular') {
            filtered.sort((a, b) => b.likes - a.likes);
        } else {
            filtered.sort((a, b) => b.timestamp - a.timestamp);
        }

        const feed = document.getElementById('postsFeed');
        const empty = document.getElementById('emptyFeed');

        if (filtered.length === 0) {
            feed.classList.add('hidden');
            empty.classList.remove('hidden');
            return;
        }

        feed.classList.remove('hidden');
        empty.classList.add('hidden');

        feed.innerHTML = filtered.map(post => {
            const time = timeAgo(post.timestamp);
            const catIcon = getCategoryIcon(post.category);
            const catLabel = getCategoryLabel(post.category);
            const user = getCurrentUser();
            const liked = user ? post.likedBy.includes(user.email) : false;

            return `
                <div class="glass-effect rounded-2xl p-5 border border-gray-800 post-card transition-all cursor-pointer" onclick="openPost('${post.id}')">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-full ${post.avatar === 'GT' ? 'bg-gradient-to-br from-yellow-500 to-orange-500' : 'bg-gradient-to-br from-brand-blue to-brand-cyan'} flex items-center justify-center flex-shrink-0 text-sm font-bold">${post.avatar}</div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="font-semibold text-sm">${escapeHtml(post.author)}</span>
                                ${post.solved ? '<span class="text-xs bg-brand-green/20 text-brand-green px-2 py-0.5 rounded-full"><i class="fas fa-check-circle mr-1"></i>Solved</span>' : ''}
                                <span class="text-xs text-gray-500">${time}</span>
                            </div>
                            <div class="flex items-center gap-2 mt-1 mb-2">
                                <span class="text-xs px-2 py-0.5 rounded-full bg-gray-800 text-gray-400"><i class="${catIcon} mr-1"></i>${catLabel}</span>
                            </div>
                            <p class="text-gray-300 text-sm leading-relaxed">${escapeHtml(post.text).substring(0, 200)}${post.text.length > 200 ? '...' : ''}</p>
                            <div class="flex items-center gap-4 mt-3 text-xs text-gray-500">
                                <button onclick="event.stopPropagation(); toggleLike('${post.id}')" class="flex items-center gap-1 hover:text-brand-cyan transition-colors ${liked ? 'text-brand-cyan' : ''}">
                                    <i class="${liked ? 'fas' : 'far'} fa-heart"></i> ${post.likes}
                                </button>
                                <span class="flex items-center gap-1"><i class="far fa-comment"></i> ${post.comments.length}</span>
                                ${post.comments.some(c => c.isAI) ? '<span class="flex items-center gap-1 text-brand-cyan"><i class="fas fa-robot"></i> AI answered</span>' : ''}
                                ${post.comments.some(c => c.isStaff) ? '<span class="flex items-center gap-1 text-yellow-400"><i class="fas fa-headset"></i> Staff replied</span>' : ''}
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }).join('');

        updateCategoryCounts();
    }

    window.toggleLike = function (postId) {
        const user = getCurrentUser();
        if (!user) return;
        const posts = getPosts();
        const post = posts.find(p => p.id === postId);
        if (!post) return;

        const idx = post.likedBy.indexOf(user.email);
        if (idx > -1) {
            post.likedBy.splice(idx, 1);
            post.likes = Math.max(0, post.likes - 1);
        } else {
            post.likedBy.push(user.email);
            post.likes++;
        }
        setPosts(posts);
        renderPosts();
    };

    window.filterCategory = function (cat) {
        currentCategory = cat;
        document.querySelectorAll('.category-pill').forEach(el => el.classList.remove('active'));
        event.target.closest('.category-pill').classList.add('active');

        const labels = { all: 'All Problems', phone: 'Phone Issues', computer: 'Computer Issues', network: 'Network / WiFi', software: 'Software / Apps', security: 'Security / Virus', other: 'Other' };
        document.getElementById('feedLabel').textContent = labels[cat] || 'All Problems';
        renderPosts();
    };

    window.sortPosts = function (sort) {
        currentSort = sort;
        document.getElementById('sortNewest').className = sort === 'newest' ? 'px-3 py-1 rounded-lg bg-brand-blue/20 text-brand-cyan text-xs' : 'px-3 py-1 rounded-lg hover:bg-gray-800 text-xs transition-colors';
        document.getElementById('sortPopular').className = sort === 'popular' ? 'px-3 py-1 rounded-lg bg-brand-blue/20 text-brand-cyan text-xs' : 'px-3 py-1 rounded-lg hover:bg-gray-800 text-xs transition-colors';
        renderPosts();
    };

    // ===== POST DETAIL MODAL =====
    window.openPost = function (postId) {
        const posts = getPosts();
        const post = posts.find(p => p.id === postId);
        if (!post) return;

        const modal = document.getElementById('postModal');
        const content = document.getElementById('postModalContent');
        const time = timeAgo(post.timestamp);
        const catIcon = getCategoryIcon(post.category);
        const catLabel = getCategoryLabel(post.category);
        const user = getCurrentUser();

        content.innerHTML = `
            <div class="flex justify-between items-start mb-4">
                <div class="flex items-start gap-3">
                    <div class="w-12 h-12 rounded-full ${post.avatar === 'GT' ? 'bg-gradient-to-br from-yellow-500 to-orange-500' : 'bg-gradient-to-br from-brand-blue to-brand-cyan'} flex items-center justify-center flex-shrink-0 font-bold">${post.avatar}</div>
                    <div>
                        <span class="font-semibold">${escapeHtml(post.author)}</span>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="text-xs px-2 py-0.5 rounded-full bg-gray-800 text-gray-400"><i class="${catIcon} mr-1"></i>${catLabel}</span>
                            <span class="text-xs text-gray-500">${time}</span>
                            ${post.solved ? '<span class="text-xs bg-brand-green/20 text-brand-green px-2 py-0.5 rounded-full"><i class="fas fa-check-circle mr-1"></i>Solved</span>' : ''}
                        </div>
                    </div>
                </div>
                <button onclick="closePostModal()" class="text-gray-500 hover:text-white text-xl"><i class="fas fa-times"></i></button>
            </div>

            <p class="text-gray-300 leading-relaxed mb-4 whitespace-pre-wrap">${escapeHtml(post.text)}</p>

            <div class="flex items-center gap-4 mb-6 text-sm text-gray-500 border-b border-gray-800 pb-4">
                <button onclick="toggleLikeInModal('${post.id}')" class="flex items-center gap-1 hover:text-brand-cyan transition-colors ${user && post.likedBy.includes(user.email) ? 'text-brand-cyan' : ''}">
                    <i class="${user && post.likedBy.includes(user.email) ? 'fas' : 'far'} fa-heart"></i> ${post.likes} likes
                </button>
                <span><i class="far fa-comment mr-1"></i> ${post.comments.length} comments</span>
                ${post.author === user?.name && !post.solved ? `<button onclick="markSolved('${post.id}')" class="ml-auto text-brand-green hover:underline"><i class="fas fa-check-circle mr-1"></i>Mark as Solved</button>` : ''}
            </div>

            <h4 class="font-bold text-sm mb-4">Comments (${post.comments.length})</h4>
            <div class="space-y-3 mb-4 max-h-60 overflow-y-auto">
                ${post.comments.map(c => `
                    <div class="flex gap-3 ${c.isAI ? 'bg-brand-blue/5 rounded-xl p-3 border border-brand-cyan/10' : c.isStaff ? 'bg-yellow-500/5 rounded-xl p-3 border border-yellow-500/10' : ''}">
                        <div class="w-8 h-8 rounded-full ${c.isAI ? 'bg-brand-cyan/20' : c.isStaff ? 'bg-yellow-500/20' : 'bg-gray-700'} flex items-center justify-center flex-shrink-0 text-xs font-bold">
                            ${c.isAI ? '<i class="fas fa-robot text-brand-cyan"></i>' : c.isStaff ? '<i class="fas fa-headset text-yellow-400"></i>' : c.avatar}
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-sm ${c.isAI ? 'text-brand-cyan' : c.isStaff ? 'text-yellow-400' : ''}">${escapeHtml(c.author)}</span>
                                ${c.isAI ? '<span class="text-xs bg-brand-cyan/20 text-brand-cyan px-1.5 py-0.5 rounded">AI</span>' : ''}
                                ${c.isStaff ? '<span class="text-xs bg-yellow-500/20 text-yellow-400 px-1.5 py-0.5 rounded">Staff</span>' : ''}
                                <span class="text-xs text-gray-500">${timeAgo(c.timestamp)}</span>
                            </div>
                            <p class="text-gray-400 text-sm mt-1 whitespace-pre-wrap">${formatAIText(escapeHtml(c.text))}</p>
                        </div>
                    </div>
                `).join('')}
            </div>

            <div class="flex gap-2 border-t border-gray-800 pt-4">
                <input type="text" id="commentInput" class="flex-1 bg-gray-900/50 border border-gray-700 rounded-xl px-4 py-2 text-sm text-white focus:border-brand-cyan focus:outline-none" placeholder="Write a comment..." onkeydown="if(event.key==='Enter')addComment('${post.id}')">
                <button onclick="addComment('${post.id}')" class="px-4 py-2 bg-brand-blue rounded-xl text-sm hover:bg-brand-blue/80 transition-colors"><i class="fas fa-paper-plane"></i></button>
            </div>
        `;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
            content.classList.remove('scale-95', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 10);
    };

    window.closePostModal = function () {
        const modal = document.getElementById('postModal');
        const content = document.getElementById('postModalContent');
        content.classList.remove('scale-100', 'opacity-100');
        content.classList.add('scale-95', 'opacity-0');
        setTimeout(() => { modal.classList.add('hidden'); modal.classList.remove('flex'); }, 300);
    };

    window.addComment = function (postId) {
        const input = document.getElementById('commentInput');
        const text = input.value.trim();
        if (!text) return;

        const user = getCurrentUser();
        const posts = getPosts();
        const post = posts.find(p => p.id === postId);
        if (!post) return;

        post.comments.push({
            id: 'c' + Date.now(),
            author: user.name,
            avatar: user.avatar,
            text: text,
            timestamp: Date.now(),
            likes: 0,
            likedBy: []
        });
        setPosts(posts);
        openPost(postId); // Re-render modal
        renderPosts();
    };

    window.toggleLikeInModal = function (postId) {
        toggleLike(postId);
        openPost(postId);
    };

    window.markSolved = function (postId) {
        const posts = getPosts();
        const post = posts.find(p => p.id === postId);
        if (post) {
            post.solved = true;
            setPosts(posts);
            openPost(postId);
            renderPosts();
            updateStats();
        }
    };

    // ===== AI ASSISTANT =====
    window.openAIAssistant = function () {
        document.getElementById('aiInput').focus();
    };

    window.sendAIMessage = function () {
        const input = document.getElementById('aiInput');
        const text = input.value.trim();
        if (!text) return;
        input.value = '';

        const chat = document.getElementById('aiChat');
        const user = getCurrentUser();

        // Add user message
        chat.innerHTML += `
            <div class="flex gap-2 justify-end">
                <div class="bg-brand-blue/20 rounded-xl rounded-tr-none px-3 py-2 text-sm max-w-[85%]">${escapeHtml(text)}</div>
                <div class="w-7 h-7 rounded-full bg-gradient-to-br from-brand-blue to-brand-cyan flex items-center justify-center flex-shrink-0 text-xs font-bold">${user.avatar}</div>
            </div>
        `;

        // Typing indicator
        const typingId = 'typing-' + Date.now();
        chat.innerHTML += `
            <div class="flex gap-2" id="${typingId}">
                <div class="w-7 h-7 rounded-full bg-brand-blue/30 flex items-center justify-center flex-shrink-0 text-xs"><i class="fas fa-robot"></i></div>
                <div class="bg-gray-800/50 rounded-xl rounded-tl-none px-4 py-3">
                    <div class="flex gap-1">
                        <span class="typing-dot w-2 h-2 rounded-full bg-brand-cyan inline-block"></span>
                        <span class="typing-dot w-2 h-2 rounded-full bg-brand-cyan inline-block"></span>
                        <span class="typing-dot w-2 h-2 rounded-full bg-brand-cyan inline-block"></span>
                    </div>
                </div>
            </div>
        `;
        chat.scrollTop = chat.scrollHeight;

        // AI response after delay
        setTimeout(() => {
            const typingEl = document.getElementById(typingId);
            if (typingEl) typingEl.remove();

            const response = getAIResponse(text);
            chat.innerHTML += `
                <div class="flex gap-2">
                    <div class="w-7 h-7 rounded-full bg-brand-blue/30 flex items-center justify-center flex-shrink-0 text-xs"><i class="fas fa-robot"></i></div>
                    <div class="bg-gray-800/50 rounded-xl rounded-tl-none px-3 py-2 text-sm text-gray-300 max-w-[85%]">${formatAIText(escapeHtml(response))}</div>
                </div>
            `;
            chat.scrollTop = chat.scrollHeight;
        }, 1200 + Math.random() * 800);
    };

    window.clearAIChat = function () {
        document.getElementById('aiChat').innerHTML = `
            <div class="flex gap-2">
                <div class="w-7 h-7 rounded-full bg-brand-blue/30 flex items-center justify-center flex-shrink-0 text-xs"><i class="fas fa-robot"></i></div>
                <div class="bg-gray-800/50 rounded-xl rounded-tl-none px-3 py-2 text-sm text-gray-300 max-w-[85%]">
                    Hi! I'm <strong>FixBot</strong>, your AI tech assistant. Describe any IT problem and I'll help you solve it. If I can't fix it, I'll connect you with a human from Gary's Tech Hub.
                </div>
            </div>
        `;
    };

    // ===== HUMAN SUPPORT MODAL =====
    window.openHumanSupport = function () {
        const modal = document.getElementById('humanModal');
        const content = document.getElementById('humanModalContent');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
            content.classList.remove('scale-95', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 10);
    };

    window.closeHumanModal = function () {
        const modal = document.getElementById('humanModal');
        const content = document.getElementById('humanModalContent');
        content.classList.remove('scale-100', 'opacity-100');
        content.classList.add('scale-95', 'opacity-0');
        setTimeout(() => { modal.classList.add('hidden'); modal.classList.remove('flex'); }, 300);
    };

    // ===== HELPERS =====
    function timeAgo(ts) {
        const diff = Date.now() - ts;
        const mins = Math.floor(diff / 60000);
        if (mins < 1) return 'just now';
        if (mins < 60) return mins + 'm ago';
        const hrs = Math.floor(mins / 60);
        if (hrs < 24) return hrs + 'h ago';
        const days = Math.floor(hrs / 24);
        if (days < 7) return days + 'd ago';
        return new Date(ts).toLocaleDateString('en-IE', { day: 'numeric', month: 'short' });
    }

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    function formatAIText(text) {
        return text
            .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
            .replace(/\n/g, '<br>');
    }

    function getCategoryIcon(cat) {
        const icons = { phone: 'fas fa-mobile-alt', computer: 'fas fa-laptop', network: 'fas fa-wifi', software: 'fas fa-code', security: 'fas fa-shield-alt', other: 'fas fa-question-circle' };
        return icons[cat] || icons.other;
    }

    function getCategoryLabel(cat) {
        const labels = { phone: 'Phone', computer: 'Computer', network: 'Network', software: 'Software', security: 'Security', other: 'Other' };
        return labels[cat] || 'Other';
    }

    function updateCategoryCounts() {
        const posts = getPosts();
        document.getElementById('countAll').textContent = posts.length;
        document.getElementById('countPhone').textContent = posts.filter(p => p.category === 'phone').length;
        document.getElementById('countComputer').textContent = posts.filter(p => p.category === 'computer').length;
        document.getElementById('countNetwork').textContent = posts.filter(p => p.category === 'network').length;
        document.getElementById('countSoftware').textContent = posts.filter(p => p.category === 'software').length;
        document.getElementById('countSecurity').textContent = posts.filter(p => p.category === 'security').length;
        document.getElementById('countOther').textContent = posts.filter(p => p.category === 'other').length;
    }

    function updateStats() {
        const posts = getPosts();
        const users = getUsers();
        document.getElementById('statPosts').textContent = posts.length;
        document.getElementById('statSolutions').textContent = posts.filter(p => p.solved).length;
        document.getElementById('statMembers').textContent = Math.max(users.length, 47); // show minimum realistic count
    }

    // ===== NAVBAR SCROLL =====
    window.addEventListener('scroll', () => {
        const navbar = document.getElementById('navbar');
        if (navbar) {
            navbar.style.background = window.scrollY > 50 ? 'rgba(10, 14, 26, 0.95)' : 'rgba(255, 255, 255, 0.05)';
        }
    });

    // ===== INIT =====
    function init() {
        const user = getCurrentUser();
        if (user) {
            enterPlatform(user);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
