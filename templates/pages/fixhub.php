<?php
$pageTitle = 'FixHub Community | ' . getSetting('site_name');
$pageDescription = 'Join the FixHub community for tech support and problem solving.';
$pageCanonical = SITE_URL . '/fixhub';

require_once __DIR__ . '/../partials/head.php';
require_once __DIR__ . '/../partials/nav.php';
?>

<style>
.typing-dot { animation: typingBounce 1.4s infinite ease-in-out both; }
.typing-dot:nth-child(1) { animation-delay: -0.32s; }
.typing-dot:nth-child(2) { animation-delay: -0.16s; }
@keyframes typingBounce { 0%, 80%, 100% { transform: scale(0); } 40% { transform: scale(1); } }
.post-card:hover { border-color: rgba(0, 212, 255, 0.3); }
.category-pill.active { background: rgba(0, 102, 255, 0.2); color: #00d4ff; border-color: rgba(0, 212, 255, 0.3); }
</style>

<div class="pt-20">
    <!-- Auth Gate -->
    <div id="authGate">
        <section class="py-12">
            <div class="max-w-md mx-auto px-4">
                <div class="text-center mb-8">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-brand-blue to-brand-cyan flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-tools text-2xl"></i>
                    </div>
                    <h1 class="text-3xl md:text-4xl font-bold mb-2 font-tech">Fix<span class="gradient-text">Hub</span></h1>
                    <p class="text-gray-400">Community tech support powered by AI</p>
                </div>

                <!-- Login Form -->
                <div id="loginForm" class="glass-effect rounded-2xl p-6 border border-gray-800">
                    <h3 class="text-lg font-bold mb-4">Log In</h3>
                    <input type="email" id="loginEmail" placeholder="Email address" class="w-full bg-gray-900/50 border border-gray-700 rounded-xl px-4 py-3 text-white mb-3 focus:border-brand-cyan focus:outline-none">
                    <input type="password" id="loginPassword" placeholder="Password" class="w-full bg-gray-900/50 border border-gray-700 rounded-xl px-4 py-3 text-white mb-4 focus:border-brand-cyan focus:outline-none" onkeydown="if(event.key==='Enter')handleLogin()">
                    <button onclick="handleLogin()" class="w-full py-3 bg-gradient-to-r from-brand-blue to-brand-cyan rounded-xl font-bold hover:shadow-lg hover:shadow-brand-cyan/50 transition-all">Log In</button>
                    <p class="text-center text-gray-500 text-sm mt-4">Don't have an account? <button onclick="showSignup()" class="text-brand-cyan hover:underline">Sign Up</button></p>
                </div>

                <!-- Signup Form -->
                <div id="signupForm" class="glass-effect rounded-2xl p-6 border border-gray-800 hidden">
                    <h3 class="text-lg font-bold mb-4">Create Account</h3>
                    <input type="text" id="signupName" placeholder="Full name" class="w-full bg-gray-900/50 border border-gray-700 rounded-xl px-4 py-3 text-white mb-3 focus:border-brand-cyan focus:outline-none">
                    <input type="email" id="signupEmail" placeholder="Email address" class="w-full bg-gray-900/50 border border-gray-700 rounded-xl px-4 py-3 text-white mb-3 focus:border-brand-cyan focus:outline-none">
                    <input type="password" id="signupPassword" placeholder="Password (min 6 characters)" class="w-full bg-gray-900/50 border border-gray-700 rounded-xl px-4 py-3 text-white mb-4 focus:border-brand-cyan focus:outline-none" onkeydown="if(event.key==='Enter')handleSignup()">
                    <button onclick="handleSignup()" class="w-full py-3 bg-gradient-to-r from-brand-blue to-brand-cyan rounded-xl font-bold hover:shadow-lg hover:shadow-brand-cyan/50 transition-all">Create Account</button>
                    <p class="text-center text-gray-500 text-sm mt-4">Already have an account? <button onclick="showLogin()" class="text-brand-cyan hover:underline">Log In</button></p>
                </div>
            </div>
        </section>
    </div>

    <!-- Platform (hidden until logged in) -->
    <div id="platform" class="hidden">
        <section class="py-6">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Header Bar -->
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h1 class="text-2xl md:text-3xl font-bold font-tech">Fix<span class="gradient-text">Hub</span></h1>
                        <p class="text-gray-500 text-sm">Community tech support</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="flex items-center gap-2">
                            <div id="userAvatar" class="w-9 h-9 rounded-full bg-gradient-to-br from-brand-blue to-brand-cyan flex items-center justify-center text-xs font-bold"></div>
                            <span id="userName" class="text-sm font-medium hidden sm:inline"></span>
                        </div>
                        <button onclick="handleLogout()" class="text-gray-500 hover:text-red-400 text-sm transition-colors" title="Log out"><i class="fas fa-sign-out-alt"></i></button>
                    </div>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-3 mb-6">
                    <div class="glass-effect rounded-xl p-3 border border-gray-800 text-center">
                        <div id="statPosts" class="text-xl font-bold text-brand-cyan">0</div>
                        <div class="text-xs text-gray-500">Problems</div>
                    </div>
                    <div class="glass-effect rounded-xl p-3 border border-gray-800 text-center">
                        <div id="statSolutions" class="text-xl font-bold text-brand-green">0</div>
                        <div class="text-xs text-gray-500">Solved</div>
                    </div>
                    <div class="glass-effect rounded-xl p-3 border border-gray-800 text-center">
                        <div id="statMembers" class="text-xl font-bold text-brand-purple">0</div>
                        <div class="text-xs text-gray-500">Members</div>
                    </div>
                </div>

                <div class="grid lg:grid-cols-3 gap-6">
                    <!-- Sidebar -->
                    <div class="lg:col-span-1 space-y-4 order-2 lg:order-1">
                        <!-- Categories -->
                        <div class="glass-effect rounded-2xl p-4 border border-gray-800">
                            <h3 class="font-bold text-sm mb-3"><i class="fas fa-layer-group mr-2 text-brand-cyan"></i>Categories</h3>
                            <div class="space-y-1">
                                <button onclick="filterCategory('all')" class="category-pill active w-full flex items-center justify-between px-3 py-2 rounded-lg text-sm hover:bg-gray-800 transition-colors">
                                    <span><i class="fas fa-globe mr-2"></i>All Problems</span>
                                    <span id="countAll" class="text-xs bg-gray-800 px-2 py-0.5 rounded-full">0</span>
                                </button>
                                <button onclick="filterCategory('phone')" class="category-pill w-full flex items-center justify-between px-3 py-2 rounded-lg text-sm hover:bg-gray-800 transition-colors">
                                    <span><i class="fas fa-mobile-alt mr-2"></i>Phone</span>
                                    <span id="countPhone" class="text-xs bg-gray-800 px-2 py-0.5 rounded-full">0</span>
                                </button>
                                <button onclick="filterCategory('computer')" class="category-pill w-full flex items-center justify-between px-3 py-2 rounded-lg text-sm hover:bg-gray-800 transition-colors">
                                    <span><i class="fas fa-laptop mr-2"></i>Computer</span>
                                    <span id="countComputer" class="text-xs bg-gray-800 px-2 py-0.5 rounded-full">0</span>
                                </button>
                                <button onclick="filterCategory('network')" class="category-pill w-full flex items-center justify-between px-3 py-2 rounded-lg text-sm hover:bg-gray-800 transition-colors">
                                    <span><i class="fas fa-wifi mr-2"></i>Network</span>
                                    <span id="countNetwork" class="text-xs bg-gray-800 px-2 py-0.5 rounded-full">0</span>
                                </button>
                                <button onclick="filterCategory('software')" class="category-pill w-full flex items-center justify-between px-3 py-2 rounded-lg text-sm hover:bg-gray-800 transition-colors">
                                    <span><i class="fas fa-code mr-2"></i>Software</span>
                                    <span id="countSoftware" class="text-xs bg-gray-800 px-2 py-0.5 rounded-full">0</span>
                                </button>
                                <button onclick="filterCategory('security')" class="category-pill w-full flex items-center justify-between px-3 py-2 rounded-lg text-sm hover:bg-gray-800 transition-colors">
                                    <span><i class="fas fa-shield-alt mr-2"></i>Security</span>
                                    <span id="countSecurity" class="text-xs bg-gray-800 px-2 py-0.5 rounded-full">0</span>
                                </button>
                                <button onclick="filterCategory('other')" class="category-pill w-full flex items-center justify-between px-3 py-2 rounded-lg text-sm hover:bg-gray-800 transition-colors">
                                    <span><i class="fas fa-question-circle mr-2"></i>Other</span>
                                    <span id="countOther" class="text-xs bg-gray-800 px-2 py-0.5 rounded-full">0</span>
                                </button>
                            </div>
                        </div>

                        <!-- AI Assistant -->
                        <div class="glass-effect rounded-2xl p-4 border border-brand-cyan/20">
                            <div class="flex items-center justify-between mb-3">
                                <h3 class="font-bold text-sm"><i class="fas fa-robot mr-2 text-brand-cyan"></i>FixBot AI</h3>
                                <button onclick="clearAIChat()" class="text-xs text-gray-500 hover:text-white"><i class="fas fa-redo"></i></button>
                            </div>
                            <div id="aiChat" class="space-y-3 max-h-64 overflow-y-auto mb-3 text-sm">
                                <div class="flex gap-2">
                                    <div class="w-7 h-7 rounded-full bg-brand-blue/30 flex items-center justify-center flex-shrink-0 text-xs"><i class="fas fa-robot"></i></div>
                                    <div class="bg-gray-800/50 rounded-xl rounded-tl-none px-3 py-2 text-sm text-gray-300 max-w-[85%]">
                                        Hi! I'm <strong>FixBot</strong>, your AI tech assistant. Describe any IT problem and I'll help you solve it. If I can't fix it, I'll connect you with a human from Gary's Tech Hub.
                                    </div>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <input type="text" id="aiInput" placeholder="Ask FixBot..." class="flex-1 bg-gray-900/50 border border-gray-700 rounded-xl px-3 py-2 text-sm text-white focus:border-brand-cyan focus:outline-none" onkeydown="if(event.key==='Enter')sendAIMessage()">
                                <button onclick="sendAIMessage()" class="px-3 py-2 bg-brand-cyan/20 text-brand-cyan rounded-xl hover:bg-brand-cyan/30 transition-colors text-sm"><i class="fas fa-paper-plane"></i></button>
                            </div>
                        </div>

                        <!-- Human Support -->
                        <button onclick="openHumanSupport()" class="w-full glass-effect rounded-2xl p-4 border border-yellow-500/20 text-left hover:border-yellow-500/40 transition-colors">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-yellow-500/20 flex items-center justify-center flex-shrink-0"><i class="fas fa-headset text-yellow-400"></i></div>
                                <div>
                                    <h4 class="font-bold text-sm">Talk to a Human</h4>
                                    <p class="text-xs text-gray-500">Get help from Gary's Tech Hub staff</p>
                                </div>
                            </div>
                        </button>
                    </div>

                    <!-- Main Feed -->
                    <div class="lg:col-span-2 order-1 lg:order-2">
                        <!-- New Post -->
                        <div class="glass-effect rounded-2xl p-4 border border-gray-800 mb-4">
                            <h3 class="font-bold text-sm mb-3"><i class="fas fa-plus-circle mr-2 text-brand-cyan"></i>Post Your IT Problem</h3>
                            <textarea id="newPostText" rows="3" placeholder="Describe your tech problem in detail..." class="w-full bg-gray-900/50 border border-gray-700 rounded-xl px-4 py-3 text-sm text-white focus:border-brand-cyan focus:outline-none resize-none mb-3"></textarea>
                            <div class="flex items-center justify-between">
                                <select id="newPostCategory" class="bg-gray-900/50 border border-gray-700 rounded-lg px-3 py-2 text-sm text-white focus:border-brand-cyan focus:outline-none">
                                    <option value="phone">Phone</option>
                                    <option value="computer">Computer</option>
                                    <option value="network">Network / WiFi</option>
                                    <option value="software">Software / Apps</option>
                                    <option value="security">Security / Virus</option>
                                    <option value="other">Other</option>
                                </select>
                                <button onclick="createPost()" class="px-5 py-2 bg-gradient-to-r from-brand-blue to-brand-cyan rounded-xl text-sm font-bold hover:shadow-lg hover:shadow-brand-cyan/50 transition-all"><i class="fas fa-paper-plane mr-1"></i>Post</button>
                            </div>
                        </div>

                        <!-- Feed Controls -->
                        <div class="flex items-center justify-between mb-4">
                            <h3 id="feedLabel" class="font-bold text-sm">All Problems</h3>
                            <div class="flex gap-1">
                                <button id="sortNewest" onclick="sortPosts('newest')" class="px-3 py-1 rounded-lg bg-brand-blue/20 text-brand-cyan text-xs">Newest</button>
                                <button id="sortPopular" onclick="sortPosts('popular')" class="px-3 py-1 rounded-lg hover:bg-gray-800 text-xs transition-colors">Popular</button>
                            </div>
                        </div>

                        <!-- Posts Feed -->
                        <div id="postsFeed" class="space-y-3"></div>

                        <!-- Empty Feed -->
                        <div id="emptyFeed" class="hidden text-center py-12">
                            <i class="fas fa-comments text-4xl text-gray-700 mb-4"></i>
                            <p class="text-gray-500">No posts in this category yet. Be the first to ask a question!</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- Post Detail Modal -->
<div id="postModal" class="hidden fixed inset-0 z-50 items-center justify-center bg-black/70 p-4">
    <div id="postModalContent" class="glass-effect rounded-2xl border border-gray-800 p-6 max-w-2xl w-full max-h-[85vh] overflow-y-auto transform scale-95 opacity-0 transition-all duration-300">
    </div>
</div>

<!-- Human Support Modal -->
<div id="humanModal" class="hidden fixed inset-0 z-50 items-center justify-center bg-black/70 p-4">
    <div id="humanModalContent" class="glass-effect rounded-2xl border border-gray-800 p-6 max-w-md w-full transform scale-95 opacity-0 transition-all duration-300">
        <div class="flex justify-between items-start mb-4">
            <h3 class="text-lg font-bold"><i class="fas fa-headset text-yellow-400 mr-2"></i>Talk to a Human</h3>
            <button onclick="closeHumanModal()" class="text-gray-500 hover:text-white text-xl"><i class="fas fa-times"></i></button>
        </div>
        <p class="text-gray-400 text-sm mb-6">Get in touch with Gary's Tech Hub for hands-on support:</p>
        <div class="space-y-3">
            <a href="tel:+353876458519" class="flex items-center gap-3 p-3 rounded-xl bg-gray-800/50 hover:bg-gray-800 transition-colors">
                <div class="w-10 h-10 rounded-full bg-brand-blue/20 flex items-center justify-center"><i class="fas fa-phone text-brand-cyan"></i></div>
                <div>
                    <div class="font-semibold text-sm">Call Us</div>
                    <div class="text-xs text-gray-500">087 645 8519</div>
                </div>
            </a>
            <a href="https://wa.me/353876458519" target="_blank" class="flex items-center gap-3 p-3 rounded-xl bg-gray-800/50 hover:bg-gray-800 transition-colors">
                <div class="w-10 h-10 rounded-full bg-green-500/20 flex items-center justify-center"><i class="fab fa-whatsapp text-green-400"></i></div>
                <div>
                    <div class="font-semibold text-sm">WhatsApp</div>
                    <div class="text-xs text-gray-500">Chat with us instantly</div>
                </div>
            </a>
            <a href="mailto:info@garystechhub.ie" class="flex items-center gap-3 p-3 rounded-xl bg-gray-800/50 hover:bg-gray-800 transition-colors">
                <div class="w-10 h-10 rounded-full bg-purple-500/20 flex items-center justify-center"><i class="fas fa-envelope text-purple-400"></i></div>
                <div>
                    <div class="font-semibold text-sm">Email</div>
                    <div class="text-xs text-gray-500">info@garystechhub.ie</div>
                </div>
            </a>
            <a href="/contact" class="flex items-center gap-3 p-3 rounded-xl bg-gray-800/50 hover:bg-gray-800 transition-colors">
                <div class="w-10 h-10 rounded-full bg-yellow-500/20 flex items-center justify-center"><i class="fas fa-calendar-check text-yellow-400"></i></div>
                <div>
                    <div class="font-semibold text-sm">Book a Repair</div>
                    <div class="text-xs text-gray-500">Killiney Shopping Centre</div>
                </div>
            </a>
        </div>
    </div>
</div>

<div id="siteFooter" class="hidden">
<script src="<?= SITE_URL ?>/assets/js/fixhub.js"></script>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
