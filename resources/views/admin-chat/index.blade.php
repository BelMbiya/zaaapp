@extends('layouts.main')

@section('title')
    {{ __('Message') }}
@endsection

@section('css')
<style>
    .admin-chat-msg-row .admin-chat-msg-delete-btn {
        opacity: 0;
        transition: opacity 0.2s;
        padding: 2px 6px;
        font-size: 12px;
    }
    .admin-chat-msg-row:hover .admin-chat-msg-delete-btn {
        opacity: 1;
    }
    .admin-chat-refresh-icon {
        font-size: 14px;
        transition: transform 0.3s;
        text-decoration: none;
    }
    .admin-chat-refresh-icon:hover {
        color: var(--bs-primary) !important;
    }
    .admin-chat-refresh-icon.refreshing i {
        animation: spin 0.8s linear infinite;
    }
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
</style>
@endsection

@section('page-title')
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h4>@yield('title')</h4>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <section class="section admin-chat-ui">
        <div class="row">
            <div class="col-12">
                <div class="card chat-main-card">
                    <div class="card-body p-2 p-md-3 h-100">
                        <div class="row g-0 h-100 m-0 w-100">
                            <!-- Products Section -->
                            <div class="col-xl-4 col-lg-4 col-md-4 col-12 h-100 px-2 pb-3 pb-md-0">
                                <div class="d-flex flex-column chat-sidebar chat-panel h-100 w-100">
                                <div class="p-3 flex-shrink-0 d-flex justify-content-between align-items-center panel-head">
                                    <h5 class="mb-0 panel-title">{{ __('Products') }}</h5>
                                    <a href="javascript:void(0)" class="text-muted admin-chat-refresh-icon" id="refresh-products-btn" title="{{ __('Refresh Products') }}">
                                        <i class="fas fa-sync-alt"></i>
                                    </a>
                                </div>
                                <div class="p-3 border-bottom flex-shrink-0">
                                    <div class="input-group admin-chat-search-group">
                                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                                        <input type="text" class="form-control" id="product-search" placeholder="{{ __('Q Search...') }}">
                                    </div>
                                </div>
                                <div id="products-list" class="flex-grow-1 chat-scrollable chat-scroll-hide">
                                    <!-- Products will be loaded here -->
                                </div>
                                </div>
                            </div>

                            <!-- Chats Section -->
                            <div class="col-xl-3 col-lg-3 col-md-4 col-12 h-100 px-2 pb-3 pb-md-0">
                                <div class="d-flex flex-column chat-sidebar chat-panel h-100 w-100">
                                <div class="p-3 border-bottom flex-shrink-0 d-flex justify-content-between align-items-center panel-head">
                                    <div>
                                        <h5 class="mb-0 panel-title">{{ __('Chats') }}</h5>
                                        <small class="text-muted chat-summary" id="chats-summary">0 {{ __('Message') }}, 0 {{ __('Unread') }}</small>
                                    </div>
                                    <a href="javascript:void(0)" class="text-muted admin-chat-refresh-icon" id="refresh-chats-btn" title="{{ __('Refresh Chats') }}">
                                        <i class="fas fa-sync-alt"></i>
                                    </a>
                                </div>
                                <div id="chats-list" class="flex-grow-1 chat-scrollable chat-scroll-hide">
                                    <div class="text-center p-4 mt-5">
                                        <img src="{{ asset('assets/images/chats/chat-section-emtpy.png') }}" alt="{{ __('No Chat Found') }}" class="admin-chat-empty-icon">
                                        <h5 class="admin-chat-empty-title">{{ __('No Chat Found') }}</h5>
                                        <p class="text-muted admin-chat-empty-subtitle">{{ __("It Look's Like there is no Chat Available") }}</p>
                                    </div>
                                </div>
                                </div>
                            </div>

                            <!-- Chat Window Section -->
                            <div class="col-xl-5 col-lg-5 col-md-4 col-12 h-100 px-2 pb-3 pb-md-0">
                                <div class="d-flex flex-column chat-window chat-panel h-100 w-100">
                                @if(!$firebaseWebConfigured)
                                <div class="alert alert-info m-3 mb-0" role="alert">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>{{ __('Live Chat Setup Required') }}:</strong> 
                                    {{ __('To enable real-time chat refresh, please configure Firebase web settings.') }}
                                    <a href="{{ route('settings.firebase.index') }}" class="alert-link ms-1">{{ __('Go to Firebase Settings') }}</a>
                                    <div class="small mt-2">
                                        {{ __('Required fields: Api Key, Auth Domain, Project Id, Storage Bucket, Messaging Sender Id, App Id, VAPID Key') }}
                                    </div>
                                </div>
                                @elseif(!empty($firebaseWebConfig['vapidKey']) == false)
                                <div class="alert alert-warning m-3 mb-0" role="alert">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <strong>{{ __('VAPID Key Missing') }}:</strong> 
                                    {{ __('VAPID key is required for FCM token. Please add it in Firebase Settings.') }}
                                    <a href="{{ route('settings.firebase.index') }}" class="alert-link ms-1">{{ __('Go to Firebase Settings') }}</a>
                                    <div class="small mt-2">
                                        {{ __('Get VAPID key from: Firebase Console → Project Settings → Cloud Messaging → Web Push certificates') }}
                                    </div>
                                </div>
                                @endif
                                <div class="p-3 border-bottom d-none justify-content-between align-items-center flex-shrink-0 chat-user-head" id="chat-header">
                                    <div class="d-flex align-items-center">
                                        <img src="" alt="" class="rounded-circle me-2 admin-chat-user-avatar" id="chat-user-image">
                                        <div>
                                            <h6 class="mb-0" id="chat-user-name"></h6>
                                        </div>
                                    </div>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-link" type="button" data-bs-toggle="dropdown">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li><a class="dropdown-item text-danger" href="javascript:void(0)" onclick="window.adminChatDeleteChat()"><i class="fas fa-trash-alt me-2"></i>{{ __('Delete Chat') }}</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div id="chat-messages" class="flex-grow-1 chat-scrollable chat-messages-container d-flex flex-column align-items-center justify-content-center chat-scroll-hide">
                                    <div class="text-center p-4">
                                        <img src="{{ asset('assets/images/chats/message-section-empty.png') }}" alt="{{ __('No conversation selected yet!') }}" class="admin-chat-msg-empty-icon">
                                        <h4 class="admin-chat-msg-empty-title">{{ __('No conversation selected yet!') }}</h4>
                                        <p class="text-muted mt-2 admin-chat-msg-empty-subtitle">{{ __('Pick a conversation from the sidebar to view details and messages.') }}</p>
                                    </div>
                                </div>
                                <div class="p-3 border-top flex-shrink-0" id="chat-input-container">
                                    <form id="send-message-form">
                                        <div class="input-group chat-compose-group">
                                            <button type="button" class="btn btn-outline-secondary compose-icon-btn" id="attach-file-btn" title="{{ __('Attach file') }}">
                                                @if(file_exists(public_path('assets/images/chats/attach-file-icon.png'))) <img src="{{ asset('assets/images/chats/attach-file-icon.png') }}" alt="{{ __('Attach file') }}"> @else <i class="fas fa-paperclip"></i> @endif
                                            </button>
                                            <input type="text" class="form-control" id="message-input" placeholder="{{ __('Type Messages') }}" required>
                                            <input type="file" id="file-input" accept="image/*" style="display: none;">
                                            <input type="file" id="audio-input" accept="audio/*" style="display: none;">
                                            <button type="submit" class="btn btn-primary compose-send-btn" id="send-btn">
                                                @if(file_exists(public_path('assets/images/chats/send-icon.png'))) <img src="{{ asset('assets/images/chats/send-icon.png') }}" alt="{{ __('Send') }}"> @else <i class="fas fa-paper-plane"></i> @endif
                                            </button>
                                        </div>
                                    </form>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('js')
    
    @if($firebaseWebConfigured)
    <script src="https://www.gstatic.com/firebasejs/9.0.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.0.0/firebase-messaging-compat.js"></script>
    @endif
    
    <script>
        (function() {
            'use strict';
            
            // Admin Chat Configuration
            const config = {
                currentUserId: {{ $adminUser->id ?? Auth::id() }},
                placeholderImage: '{{ asset("assets/images/logo/placeholder.png") }}',
                routes: {
                    products: '{{ route("admin-chat.products") }}',
                    chatList: '{{ route("admin-chat.chat-list") }}',
                    messages: '{{ route("admin-chat.messages") }}',
                    sendMessage: '{{ route("admin-chat.send-message") }}',
                    deleteChat: '{{ route("admin-chat.delete-chat") }}',
                    deleteMessages: '{{ route("admin-chat.delete-messages") }}'
                },
                translations: {
                    noProducts: '{{ __("No products found") }}',
                    noChats: '{{ __("No chats found") }}',
                    noMessages: '{{ __("No messages yet") }}',
                    selectChat: '{{ __("Select a chat to start messaging") }}',
                    unknownUser: '{{ __("Unknown User") }}',
                    failedProducts: '{{ __("Failed to load products") }}',
                    failedChats: '{{ __("Failed to load chats") }}',
                    failedMessages: '{{ __("Failed to load messages") }}',
                    failedSend: '{{ __("Failed to send message") }}',
                    selectChatFirst: '{{ __("Please select a chat") }}',
                    message: '{{ __("Message") }}',
                    unread: '{{ __("Unread") }}',
                    noChatFoundTitle: '{{ __("No Chat Found") }}',
                    noChatFoundDesc: '{{ __("It Look\'s Like there is no Chat Available") }}',
                    noMessageSelectedTitle: '{{ __("No conversation selected yet!") }}',
                    noMessageSelectedDesc: '{{ __("Pick a conversation from the sidebar to view details and messages.") }}',
                    confirmDeleteChat: '{{ __("Are you sure you want to delete this chat?") }}',
                    confirmDeleteMessage: '{{ __("Are you sure you want to delete this message?") }}',
                    chatDeleted: '{{ __("Chat Deleted Successfully") }}',
                    messageDeleted: '{{ __("Message Deleted Successfully") }}',
                    failedDeleteChat: '{{ __("Failed to delete chat") }}',
                    failedDeleteMessage: '{{ __("Failed to delete message") }}'
                },
                images: {
                    emptyChats: '{{ asset("assets/images/chats/chat-section-emtpy.png") }}',
                    emptyMessages: '{{ asset("assets/images/chats/message-section-empty.png") }}'
                },
                firebaseWebConfig: @json($firebaseWebConfig ?? []),
                firebaseWebConfigured: {{ $firebaseWebConfigured ? 'true' : 'false' }}
            };
            
            // Variables
            let selectedProductId = null;
            let selectedChatId = null;
            let currentUserId = config.currentUserId;
            let productsPage = 1;
            let productsHasMore = true;
            let productsLoading = false;
            let productsSearch = '';
            let messagesLoading = false;
            let currentChatId = null;
            let chatsPage = 1;
            let chatsHasMore = true;
            let chatsLoading = false;
            let messaging = null;
            let fcmTokenErrorShown = false; // Track if we've already shown the FCM error
            let fcmTokenCheckInterval = null; // Store interval ID to clear it if needed
            
            // Function to register FCM token with backend
            function registerFcmToken(token) {
                if (!token) {
                    console.error('No FCM token provided');
                    return;
                }
                
                $.ajax({
                    url: '{{ route("admin-chat.register-fcm-token") }}',
                    method: 'POST',
                    data: {
                        fcm_token: token,
                        platform_type: 'web'
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                    },
                    error: function(xhr) {
                        console.error('Failed to register FCM token:', xhr);
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            console.error('Error message:', xhr.responseJSON.message);
                        }
                    }
                });
            }
            
            // Initialize Firebase Web SDK and Service Worker if web config is available
            if (config.firebaseWebConfigured && typeof firebase !== 'undefined') {
                try {
                    const currentHostname = window.location.hostname;
                    const firebaseConfig = {
                        apiKey: config.firebaseWebConfig.apiKey,
                        authDomain: currentHostname,
                        projectId: config.firebaseWebConfig.projectId,
                        storageBucket: config.firebaseWebConfig.storageBucket,
                        messagingSenderId: config.firebaseWebConfig.messagingSenderId,
                        appId: config.firebaseWebConfig.appId
                    };
                    
                    // Check if authDomain matches current domain
                    const authDomainHostname = firebaseConfig.authDomain ? firebaseConfig.authDomain.split(':')[0] : '';
                    if (authDomainHostname && authDomainHostname !== currentHostname && !authDomainHostname.includes(currentHostname)) {
                        console.warn('⚠️ Auth Domain mismatch:');
                        console.warn('   - Config authDomain:', firebaseConfig.authDomain);
                        console.warn('   - Current domain:', currentHostname);
                        console.warn('   - Make sure authDomain in Firebase config matches your domain');
                    }
                    
                    // Initialize Firebase App
                    if (firebase.apps.length === 0) {
                        firebase.initializeApp(firebaseConfig);
                    }
                    
                    // Register Service Worker first (required for background messages)
                    if ('serviceWorker' in navigator) {
                        navigator.serviceWorker.register('/firebase-messaging-sw.js')
                            .then((registration) => {
                                
                                // Wait for service worker to be ready before getting FCM token
                                return navigator.serviceWorker.ready.then((serviceWorkerRegistration) => {
                                    
                                    // Get messaging instance (will use service worker for background messages)
                                    messaging = firebase.messaging();
                                    
                                    // Request notification permission using browser's native API (required for FCM token)
                                    // Note: We request permission but won't show browser notifications
                                    // Safari requires permission to be requested from a user gesture
                                    if ('Notification' in window) {
                                        const initFcmWithPermission = (permission) => {
                                            if (permission === 'granted' || permission === 'default') {
                                                
                                                // Wait a bit for service worker to be fully active
                                                setTimeout(() => {
                                                    // Get FCM token with service worker registration
                                                    // Use VAPID key if available, otherwise try without it
                                                    const tokenOptions = {
                                                        serviceWorkerRegistration: serviceWorkerRegistration
                                                    };
                                                    
                                                    
                                                    // Add VAPID key if available (required for FCM token)
                                                    if (config.firebaseWebConfig.vapidKey && config.firebaseWebConfig.vapidKey.trim() !== '') {
                                                        tokenOptions.vapidKey = config.firebaseWebConfig.vapidKey;
                                                    }
                                                    
                                                    messaging.getToken(tokenOptions).then((currentToken) => {
                                                        if (currentToken) {
                                                            registerFcmToken(currentToken);
                                                        } else {
                                                            console.log('⚠️ No FCM token available.');
                                                        }
                                                    }).catch((err) => {
                                                        // Check if it's a persistent permission error
                                                        const isPermissionError = err.message && err.message.includes('PERMISSION_DENIED');
                                                        
                                                        if (isPermissionError && !fcmTokenErrorShown) {
                                                            fcmTokenErrorShown = true; // Mark as shown to avoid spam
                                                            
                                                            console.error('❌ Error retrieving token:', err);
                                                            console.error('   Error Code:', err.code);
                                                            console.error('   Error Message:', err.message);
                                                            const currentDomain = window.location.hostname;
                                                            const currentOrigin = window.location.origin.replace(/^https?:\/\//, '');
                                                            const fullOrigin = window.location.origin;
                                                            
                                                            console.error('🔧 Domain Authorization Issue Detected');
                                                            console.error('   Current domain:', currentDomain);
                                                            console.error('   Current origin:', fullOrigin);
                                                            console.error('   Auth Domain in config:', firebaseConfig.authDomain);
                                                            
                                                            // Extract blocked domain from error if available
                                                            if (err.message.includes('blocked')) {
                                                                const blockedMatch = err.message.match(/referer\s+([^\s\)]+)/i);
                                                                if (blockedMatch && blockedMatch[1]) {
                                                                    const blockedDomain = blockedMatch[1].replace(/^https?:\/\//, '').replace(/\/$/, '');
                                                                    console.error('   ⚠️ Blocked referer:', blockedMatch[1]);
                                                                    console.error('   → Add this domain to Firebase authorized domains (without protocol):', blockedDomain);
                                                                }
                                                            }
                                                            
                                                            console.error('');
                                                            console.error('🔧 Steps to Fix:');
                                                            console.error('   1. Go to: https://console.firebase.google.com/project/' + firebaseConfig.projectId + '/settings/general');
                                                            console.error('   2. Scroll to "Authorized domains" section');
                                                            console.error('   3. Click "Add domain" and add these domains (ONE AT A TIME, without https://):');
                                                            console.error('      - ' + currentDomain);
                                                            if (currentDomain.startsWith('www.')) {
                                                                console.error('      - ' + currentDomain.replace('www.', ''));
                                                            } else {
                                                                console.error('      - www.' + currentDomain);
                                                            }
                                                            console.error('   4. Make sure "authDomain" in your Firebase config matches one of these domains');
                                                            console.error('   5. Wait 5-10 minutes for Firebase to propagate changes');
                                                            console.error('   6. Clear browser cache and refresh this page');
                                                            console.error('');
                                                            console.error('   ⚠️ Important: Add domains WITHOUT the protocol (https://)');
                                                            console.error('   ⚠️ Also check: API Key restrictions in Google Cloud Console');
                                                            
                                                            // Check API key restrictions
                                                            console.error('');
                                                            console.error('   Additional Check - API Key Restrictions:');
                                                            console.error('   1. Go to: https://console.cloud.google.com/apis/credentials?project=' + firebaseConfig.projectId);
                                                            console.error('   2. Find your API key (starts with: ' + (firebaseConfig.apiKey ? firebaseConfig.apiKey.substring(0, 10) + '...' : 'N/A') + ')');
                                                            console.error('   3. Check "Application restrictions" - should be "None" or include your domain');
                                                            console.error('   4. Check "API restrictions" - should include "Firebase Installations API"');
                                                            console.error('');
                                                            console.error('   💡 NOTE: Chat will still work without FCM tokens (using polling).');
                                                            console.error('   💡 FCM is only needed for real-time notifications.');
                                                        } else if (!isPermissionError) {
                                                            // Only show non-permission errors once
                                                            if (!fcmTokenErrorShown) {
                                                                fcmTokenErrorShown = true;
                                                                console.error('❌ Error retrieving token:', err);
                                                            }
                                                        }
                                                        
                                                        if (err.message && err.message.includes('applicationServerKey')) {
                                                            console.error('🔧 Fix: VAPID key is invalid or missing');
                                                            console.error('   Get VAPID key from: Firebase Console → Project Settings → Cloud Messaging → Web Push certificates');
                                                        } else {
                                                            console.error('🔧 General Firebase error. Check:');
                                                            console.error('   1. Firebase web config is correctly set in Settings → Firebase');
                                                            console.error('   2. Your domain is added to Firebase authorized domains');
                                                            console.error('   3. VAPID key is configured (if required)');
                                                            console.error('   4. API Key is not restricted or restrictions include your domain');
                                                        }
                                                    });
                                                }, 500);
                                                
                                                // Listen for foreground messages (when page is active)
                                                messaging.onMessage((payload) => {
                                                    handleChatNotification(payload);
                                                });
                                                
                                                // Monitor token changes (Firebase v9 compat way to handle token refresh)
                                                // Check token periodically and on visibility change
                                                const getTokenOptions = () => {
                                                    const options = {
                                                        serviceWorkerRegistration: serviceWorkerRegistration
                                                    };
                                                    if (config.firebaseWebConfig.vapidKey && config.firebaseWebConfig.vapidKey.trim() !== '') {
                                                        options.vapidKey = config.firebaseWebConfig.vapidKey;
                                                    }
                                                    return options;
                                                };
                                                
                                                // Only set up token checking if we successfully got a token initially
                                                // If there's a permission error, don't keep retrying
                                                if (!fcmTokenErrorShown) {
                                                    fcmTokenCheckInterval = setInterval(() => {
                                                        messaging.getToken(getTokenOptions()).then((currentToken) => {
                                                            if (currentToken) {
                                                                // Token is still valid
                                                                const storedToken = localStorage.getItem('fcm_token');
                                                                if (storedToken !== currentToken) {
                                                                    localStorage.setItem('fcm_token', currentToken);
                                                                    registerFcmToken(currentToken);
                                                                }
                                                            }
                                                        }).catch((err) => {
                                                            // If it's a permission error, stop checking
                                                            if (err.message && err.message.includes('PERMISSION_DENIED')) {
                                                                if (fcmTokenCheckInterval) {
                                                                    clearInterval(fcmTokenCheckInterval);
                                                                    fcmTokenCheckInterval = null;
                                                                }
                                                                if (!fcmTokenErrorShown) {
                                                                    fcmTokenErrorShown = true;
                                                                    console.warn('⚠️ FCM token check stopped due to permission error. Chat will work via polling.');
                                                                }
                                                            }
                                                        });
                                                    }, 30000); // Check every 30 seconds
                                                }
                                                
                                                // Also check on page visibility change (only if no permission error)
                                                if (!fcmTokenErrorShown) {
                                                    document.addEventListener('visibilitychange', () => {
                                                        if (!document.hidden && !fcmTokenErrorShown) {
                                                            messaging.getToken(getTokenOptions()).then((currentToken) => {
                                                                if (currentToken) {
                                                                    const storedToken = localStorage.getItem('fcm_token');
                                                                    if (storedToken !== currentToken) {
                                                                        localStorage.setItem('fcm_token', currentToken);
                                                                        registerFcmToken(currentToken);
                                                                    }
                                                                }
                                                            }).catch((err) => {
                                                                // Stop checking if permission error persists
                                                                if (err.message && err.message.includes('PERMISSION_DENIED')) {
                                                                    fcmTokenErrorShown = true;
                                                                }
                                                            });
                                                        }
                                                    });
                                                }
                                            } else {
                                                console.log('⚠️ Notification permission denied. FCM token may not be available.');
                                            }
                                        };

                                        // Check if permission is already granted (no user gesture needed)
                                        if (Notification.permission === 'granted') {
                                            initFcmWithPermission('granted');
                                        } else if (Notification.permission === 'denied') {
                                            console.log('⚠️ Notification permission denied. FCM token may not be available.');
                                        } else {
                                            // Permission not yet decided - request on first user interaction
                                            // Safari requires this to be called from a user gesture
                                            const requestOnUserGesture = () => {
                                                Notification.requestPermission().then(initFcmWithPermission).catch((err) => {
                                                    console.log('❌ Unable to get permission to notify:', err);
                                                });
                                                // Remove listeners after first interaction
                                                document.removeEventListener('click', requestOnUserGesture);
                                                document.removeEventListener('keydown', requestOnUserGesture);
                                            };
                                            document.addEventListener('click', requestOnUserGesture, { once: true });
                                            document.addEventListener('keydown', requestOnUserGesture, { once: true });
                                        }
                                    } else {
                                        console.log('⚠️ Notifications are not supported in this browser.');
                                    }
                                });
                            })
                            .catch((error) => {
                                console.error('❌ Service Worker registration failed:', error);
                            });
                    } else {
                        console.error('❌ Service Workers are not supported in this browser');
                    }
                    
                    // Listen for messages from Service Worker via BroadcastChannel (for background messages)
                    const broadcastChannel = new BroadcastChannel('firebase-messaging-channel');
                    broadcastChannel.addEventListener('message', (event) => {
                        if (event.data && event.data.type === 'chat-message') {
                            const itemOfferId = parseInt(event.data.itemOfferId || 0);
                            if (itemOfferId > 0) {
                                refreshChatOnNotification(itemOfferId);
                            }
                        }
                    });
                    
                } catch (error) {
                    console.error('❌ Firebase initialization error:', error);
                }
            } else {
                console.log('⚠️ Firebase web config not available.');
                console.log('📝 To enable live chat refresh, configure Firebase web settings.');
            }
            
            // Function to handle chat notifications (from foreground or service worker)
            function handleChatNotification(payload) {
                const data = payload.data || payload.notification?.data || {};
                const notificationData = payload.notification || {};
                const itemOfferId = parseInt(
                    data.item_offer_id ||
                    payload.data?.item_offer_id ||
                    payload.notification?.data?.item_offer_id ||
                    0
                );


                if (itemOfferId > 0) {
                    refreshChatOnNotification(itemOfferId);

                    // Show browser notification for foreground messages
                    // (background notifications are handled by the service worker)
                    // Only show if this chat is not currently open
                    if (currentChatId !== itemOfferId && 'Notification' in window && Notification.permission === 'granted') {
                        const title = data.title || notificationData.title || 'New Message';
                        const body = data.body || notificationData.body || 'You have a new chat message';
                        const icon = data.icon || notificationData.icon || '';
                        const notification = new Notification(title, {
                            body: body,
                            icon: icon,
                            data: { click_action: data.click_action || '' }
                        });
                        notification.onclick = function() {
                            window.focus();
                            notification.close();
                        };
                        // Auto-close after 5 seconds
                        setTimeout(() => notification.close(), 5000);
                    }
                }
            }
            
            // Function to refresh chat when notification is received
            function refreshChatOnNotification(itemOfferId) {
                // If the current chat matches, refresh messages
                if (currentChatId === itemOfferId) {
                    if (!messagesLoading) {
                        // Fetch messages first so the backend marks them as "read".
                        // Wait for it to finish, then reload the chat list to get the updated (zero) unread count.
                        loadMessages(currentChatId, true, function() {
                            if (selectedProductId) {
                                loadChatList(selectedProductId, false);
                            }
                            // Also refresh product list so the unread pointer disappears
                            productsPage = 1;
                            productsHasMore = true;
                            loadProducts(productsSearch, false);
                        });
                    }
                } else {
                    // Chat is not currently open, just refresh the list to show the new unread count
                    if (selectedProductId) {
                        loadChatList(selectedProductId, false);
                    }
                    // Refresh product list so the unread pointer appears
                    productsPage = 1;
                    productsHasMore = true;
                    loadProducts(productsSearch, false);
                }
            }
            
            // Listen for window/tab becoming visible again after being minimized/hidden
            document.addEventListener('visibilitychange', () => {
                if (!document.hidden) {
                    // Refetch messages and chats directly from server when turning on tab to catch anything that was missed
                    if (selectedProductId && !chatsLoading) {
                        loadChatList(selectedProductId, false);
                    }
                    if (currentChatId && !messagesLoading) {
                        loadMessages(currentChatId, true);
                    }
                }
            });

            $(document).ready(function() {
                // Initial load
                loadProducts();
                
                // Force scrollbar visibility check after a short delay
                setTimeout(function() {
                    const productsList = document.getElementById('products-list');
                    if (productsList && productsList.scrollHeight > productsList.clientHeight) {
                        productsList.style.overflowY = 'scroll';
                    }
                }, 500);
                
                
                // Product search with debounce
                let searchTimeout;
                $('#product-search').on('input', function() {
                    clearTimeout(searchTimeout);
                    const search = $(this).val();
                    productsSearch = search;
                    productsPage = 1;
                    productsHasMore = true;
                    $('#products-list').empty();
                    searchTimeout = setTimeout(function() {
                        loadProducts(search);
                    }, 500);
                });

                // Scroll pagination for products
                $('#products-list').on('scroll', function() {
                    if (productsLoading || !productsHasMore) return;
                    
                    const container = $(this);
                    const scrollTop = container.scrollTop();
                    const scrollHeight = container[0].scrollHeight;
                    const clientHeight = container[0].clientHeight;
                    
                    // Load more when 50px from bottom
                    if (scrollHeight - scrollTop - clientHeight <= 50) {
                        loadProducts(productsSearch, true);
                    }
                });

                // Scroll pagination for chats
                $('#chats-list').on('scroll', function() {
                    if (chatsLoading || !chatsHasMore || !selectedProductId) return;
                    
                    const container = $(this);
                    const scrollTop = container.scrollTop();
                    const scrollHeight = container[0].scrollHeight;
                    const clientHeight = container[0].clientHeight;
                    
                    // Load more when 50px from bottom
                    if (scrollHeight - scrollTop - clientHeight <= 50) {
                        loadChatList(selectedProductId, true);
                    }
                });

                // Refresh products button
                $('#refresh-products-btn').on('click', function() {
                    const btn = $(this);
                    btn.addClass('refreshing');

                    productsPage = 1;
                    productsHasMore = true;
                    productsLoading = false;
                    $('#products-list').empty();

                    loadProducts(productsSearch, false);
                    setTimeout(function() {
                        btn.removeClass('refreshing');
                    }, 600);
                });

                // Refresh chats button
                $('#refresh-chats-btn').on('click', function() {
                    if (!selectedProductId) return;
                    
                    const btn = $(this);
                    btn.addClass('refreshing');
                    
                    // Reset pagination
                    chatsPage = 1;
                    chatsHasMore = true;
                    chatsLoading = false;
                    $('#chats-list').empty();
                    
                    loadChatList(selectedProductId, false, function() {
                        btn.removeClass('refreshing');
                    });
                });

                // Send message form
                $('#send-message-form').on('submit', function(e) {
                    e.preventDefault();
                    sendMessage();
                });

                // Attach file button
                $('#attach-file-btn').on('click', function() {
                    $('#file-input').click();
                });

                $('#file-input').on('change', function() {
                    if (this.files.length > 0) {
                        sendMessage();
                    }
                });

                // Cleanup on page unload (if needed in future)
            });

            function loadProducts(search = '', append = false) {
                if (productsLoading) return;
                if (append && !productsHasMore) return;
                
                productsLoading = true;
                
                const pageToLoad = append ? productsPage + 1 : 1;
                
                $.ajax({
                    url: config.routes.products,
                    method: 'GET',
                    cache: false,
                    data: {
                        search: search,
                        page: pageToLoad
                    },
                    success: function(response) {
                        productsLoading = false;
                        if (response.error === false) {
                            const data = response.data;
                            productsHasMore = data.has_more || false;
                            
                            if (append) {
                                productsPage = pageToLoad;
                                renderProducts(data.data, true);
                            } else {
                                productsPage = data.current_page;
                                renderProducts(data.data, false);
                            }
                            
                            // Ensure scrollbar is visible if content overflows
                            setTimeout(function() {
                                const productsList = document.getElementById('products-list');
                                if (productsList && productsList.scrollHeight > productsList.clientHeight) {
                                    productsList.style.overflowY = 'scroll';
                                }
                            }, 100);
                        }
                    },
                    error: function() {
                        productsLoading = false;
                        if (!append) {
                            showErrorToast(config.translations.failedProducts);
                        }
                    }
                });
            }

            function renderProducts(products, append = false) {
                const container = $('#products-list');
                
                if (!append) {
                    container.empty();
                }

                if (products.length === 0 && !append) {
                    container.html('<div class="text-center p-4 text-muted">' + config.translations.noProducts + '</div>');
                    return;
                }

                products.forEach(function(product) {
                    const baseUrl = (typeof window.baseurl !== 'undefined' ? window.baseurl : window.location.origin + '/').replace(/\/$/, '');
                    const productImage = product.image ? (product.image.startsWith('http') ? product.image : baseUrl + '/' + product.image.replace(/^\//, '')) : config.placeholderImage;
                    
                    // Use formatted price from backend, fallback to raw price if formatted_price is empty
                    let priceDisplay = '';
                    if (product.formatted_price) {
                        priceDisplay = '<span class="fw-medium admin-chat-product-price">' + escapeHtml(product.formatted_price) + '</span>';
                    } else if (product.price && product.price > 0) {
                        // Fallback: format price manually if formatted_price is not available
                        const price = parseFloat(product.price) || 0;
                        priceDisplay = '<span class="fw-medium admin-chat-product-price">$ ' + price.toLocaleString('en-US', {minimumFractionDigits: 0, maximumFractionDigits: 2}) + '</span>';
                    }
                    
                    const unreadBadge = (product.unread_chat_count && parseInt(product.unread_chat_count) > 0) 
                        ? `<div class="unread-badge shadow-sm">${parseInt(product.unread_chat_count)}</div>` 
                        : '';
                        
                    let chattersHtml = '';
                    if (product.chatters && product.chatters.length > 0) {
                        const maxAvatars = 4;
                        const displayAvatars = product.chatters.slice(0, maxAvatars);
                        const remaining = product.chatters.length - maxAvatars;
                        
                        displayAvatars.forEach((profile, idx) => {
                            let zIndex = 5 - idx;
                            let margin = idx === 0 ? '0' : '-8px';
                            chattersHtml += `<img src="${profile}" class="rounded-circle border border-2 border-white shadow-sm admin-chat-chatter-avatar" style="margin-left: ${margin}; z-index: ${zIndex};" onerror="this.src='${config.placeholderImage}'">`;
                        });
                        
                        if (remaining > 0) {
                            chattersHtml += `<span class="ms-1 text-muted admin-chat-chatter-more">+${remaining}</span>`;
                        }
                    }

                    // Bottom row formatting Price dot Chatters
                    let priceAndChattersHtml = '';
                    if (priceDisplay && chattersHtml) {
                        priceAndChattersHtml = `<div class="d-flex align-items-center">${priceDisplay} <span class="text-muted mx-2 admin-chat-dot-separator">&#x2022;</span> <div class="d-flex align-items-center">${chattersHtml}</div></div>`;
                    } else if (chattersHtml) {
                        priceAndChattersHtml = `<div class="d-flex align-items-center">${chattersHtml}</div>`;
                    } else if (priceDisplay) {
                        priceAndChattersHtml = `<div class="d-flex align-items-center">${priceDisplay}</div>`;
                    }

                    const timeDisplay = product.last_message_time ? formatTime(product.last_message_time) : '';
                    const timeHtml = timeDisplay ? `<span class="time-text">${timeDisplay}</span>` : '';

                    const productHtml = `
                        <div class="product-item py-3 px-3 border-bottom" data-product-id="${product.id}" onclick="window.adminChatSelectProduct('${product.id}')">
                            <div class="d-flex w-100 align-items-center">
                                <img src="${productImage}" alt="${escapeHtml(product.name || '')}" class="rounded-circle shadow-sm admin-chat-product-image" onerror="this.src='${config.placeholderImage}'">
                                <div class="flex-grow-1 ms-3 d-flex flex-column justify-content-center admin-chat-flex-zero">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <div class="text-truncate admin-chat-product-title">${escapeHtml(product.name || '')}</div>
                                        ${timeHtml}
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-1">
                                        ${priceAndChattersHtml}
                                        ${unreadBadge}
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    container.append(productHtml);
                });

                // Securely reapply the active state via explicit targeting
                if (selectedProductId) {
                    $(`.product-item[data-product-id="${selectedProductId}"]`).addClass('active');
                }
            }

            window.adminChatSelectProduct = function(productId) {
                selectedChatId = null;
                currentChatId = null;
                
                selectedProductId = productId;
                $('.product-item').removeClass('active');
                $(`.product-item[data-product-id="${productId}"]`).addClass('active');
                
                // Clear chat window
                $('#chat-header').removeClass('d-flex').addClass('d-none');

                $('#chat-messages').addClass('d-flex flex-column align-items-center justify-content-center');
                $('#chat-messages').html(`
                    <div class="text-center p-4">
                        <img src="${config.images.emptyMessages}" alt="${config.translations.noMessages}" class="admin-chat-msg-empty-icon">
                        <h4 class="admin-chat-msg-empty-title">${config.translations.noMessages}</h4>
                        <p class="text-muted mt-2 admin-chat-msg-empty-subtitle">${config.translations.noMessageSelectedDesc}</p>
                    </div>
                `);

                // Reset pagination
                chatsPage = 1;
                chatsHasMore = true;
                chatsLoading = false;
                loadChatList(productId, false);
            };

            function loadChatList(productId, append = false, callback = null) {
                if (chatsLoading) {
                    if (callback) callback();
                    return;
                }
                if (append && !chatsHasMore) {
                    if (callback) callback();
                    return;
                }
                
                chatsLoading = true;
                
                const pageToLoad = append ? chatsPage + 1 : 1;
                
                $.ajax({
                    url: config.routes.chatList,
                    method: 'GET',
                    cache: false,
                    data: {
                        product_id: productId,
                        page: pageToLoad
                    },
                    success: function(response) {
                        chatsLoading = false;
                        if (response.error === false) {
                            const data = response.data;
                            chatsHasMore = data.has_more || false;
                            
                            if (append) {
                                chatsPage = pageToLoad;
                                renderChats(data.data || [], true);
                            } else {
                                chatsPage = data.current_page;
                                renderChats(data.data || [], false);
                            }
                            updateChatsSummary(data);
                            
                            // Ensure scrollbar is visible if content overflows
                            setTimeout(function() {
                                const chatsList = document.getElementById('chats-list');
                                if (chatsList && chatsList.scrollHeight > chatsList.clientHeight) {
                                    chatsList.style.overflowY = 'scroll';
                                }
                            }, 100);
                        }
                        if (callback) callback();
                    },
                    error: function() {
                        chatsLoading = false;
                        if (!append) {
                            showErrorToast(config.translations.failedChats);
                        }
                        if (callback) callback();
                    }
                });
            }

            function renderChats(chats, append = false) {
                const container = $('#chats-list');
                
                if (!append) {
                    container.empty();
                }

                if (chats.length === 0 && !append) {
                    container.html(`
                        <div class="text-center p-4 mt-5">
                            <img src="${config.images.emptyChats}" alt="${config.translations.noChatFoundTitle}" class="admin-chat-empty-icon">
                            <h5 class="admin-chat-empty-title">${config.translations.noChatFoundTitle}</h5>
                            <p class="text-muted admin-chat-empty-subtitle">${config.translations.noChatFoundDesc}</p>
                        </div>
                    `);
                    return;
                }

                chats.forEach(function(chat) {
                    const otherUser = chat.other_user || {};
                    const unreadCount = chat.unread_chat_count || 0;

                    let lastMessage = chat.last_message || config.translations.noMessages;
                    // Truncate long messages
                    if (lastMessage.length > 50) {
                        lastMessage = lastMessage.substring(0, 50) + '...';
                    }
                    const lastMessageTime = chat.last_message_time ? formatTime(chat.last_message_time) : '';

                    const chatHtml = `
                        <div class="chat-item" data-chat-id="${chat.id}" onclick="window.adminChatSelectChat(${chat.id})">
                            <div class="d-flex align-items-center">
                                <img src="${otherUser.profile || config.placeholderImage}" alt="${otherUser.name || ''}" class="me-2" onerror="this.src='${config.placeholderImage}'">
                                <div class="flex-grow-1 chat-item-content admin-chat-flex-zero">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <div class="fw-bold text-truncate admin-chat-w-120">${escapeHtml(otherUser.name || config.translations.unknownUser)}</div>
                                        <div class="d-flex flex-column align-items-end">
                                            ${lastMessageTime ? `<div class="text-primary small mb-1">${lastMessageTime}</div>` : ''}
                                            ${unreadCount > 0 ? `<span class="unread-badge">${unreadCount}</span>` : ''}
                                        </div>
                                    </div>
                                    <div class="text-muted small text-truncate">${escapeHtml(lastMessage)}</div>
                                </div>
                            </div>
                        </div>
                    `;
                    container.append(chatHtml);
                });

                // Securely reapply the active state via explicit targeting
                if (selectedChatId) {
                    $(`.chat-item[data-chat-id="${selectedChatId}"]`).addClass('active');
                }
            }

            function updateChatsSummary(data) {
                const chats = data.data || [];
                const total = data.total !== undefined ? data.total : chats.length;
                const unread = chats.reduce((sum, chat) => sum + (parseInt(chat.unread_chat_count) || 0), 0);
                $('#chats-summary').text(`${total} ${config.translations.message}, ${unread} ${config.translations.unread}`);
            }

            window.adminChatSelectChat = function(chatId) {
                // Prevent multiple calls if same chat is selected
                if (selectedChatId === chatId && currentChatId === chatId) {
                    return;
                }
                
                selectedChatId = chatId;
                currentChatId = chatId;
                $('.chat-item').removeClass('active');
                $(`.chat-item[data-chat-id="${chatId}"]`).addClass('active');
                
                // Load messages
                loadMessages(chatId, false, function() {
                    // Refresh chat list to update unread counts
                    if (selectedProductId) {
                        setTimeout(function() {
                            loadChatList(selectedProductId, false);
                        }, 300);
                    }
                    // Refresh product list as well so the unread badge is cleared
                    setTimeout(function() {
                        productsPage = 1;
                        productsHasMore = true;
                        loadProducts(productsSearch, false);
                    }, 500);
                });
            };

            function loadMessages(chatId, silent = false, callback = null) {
                if (messagesLoading) {
                    if (callback) callback();
                    return;
                }
                
                if (!silent && currentChatId !== chatId) {
                    if (callback) callback();
                    return;
                }
                
                messagesLoading = true;
                
                $.ajax({
                    url: config.routes.messages,
                    method: 'GET',
                    cache: false,
                    data: { item_offer_id: chatId },
                    timeout: 10000,
                    success: function(response) {
                        messagesLoading = false;
                        
                        if (currentChatId === chatId) {
                            if (response.error === false) {
                                const messages = response.data.data || response.data || [];
                                renderMessages(messages.reverse());
                                if (!silent) {
                                    scrollToBottom();
                                } else {
                                    const container = $('#chat-messages');
                                    const scrollTop = container.scrollTop();
                                    const scrollHeight = container[0].scrollHeight;
                                    const clientHeight = container[0].clientHeight;
                                    if (scrollHeight - scrollTop - clientHeight < 100) {
                                        scrollToBottom();
                                    }
                                }
                            }
                        }
                        if (callback) callback();
                    },
                    error: function(xhr, status, error) {
                        messagesLoading = false;
                        if (!silent && currentChatId === chatId) {
                            if (status !== 'abort') {
                                showErrorToast(config.translations.failedMessages);
                            }
                        }
                        if (callback) callback();
                    },
                    complete: function() {
                        messagesLoading = false;
                    }
                });
            }

            function renderMessages(messages) {
                const container = $('#chat-messages');
                container.empty();
                // Remove the empty state flex classes correctly when messages load
                container.removeClass('d-flex flex-column align-items-center justify-content-center');
                
                // Show chat header and input
                $('#chat-header').removeClass('d-none').addClass('d-flex');


                // Get chat info for header
                const chatItem = $(`.chat-item[data-chat-id="${selectedChatId}"]`);
                const userName = chatItem.find('.fw-bold').text();
                const userImage = chatItem.find('img').attr('src');
                $('#chat-user-name').text(userName);
                $('#chat-user-image').attr('src', userImage);
                const safeUserImage = userImage || config.placeholderImage;

                if (messages.length === 0) {
                    // Set it back for the empty layout if no messages
                    container.addClass('d-flex flex-column align-items-center justify-content-center');
                    container.html(`
                        <div class="text-center p-4">
                            <img src="${config.images.emptyMessages}" alt="${config.translations.noMessages}" class="admin-chat-msg-empty-icon">
                            <h4 class="admin-chat-msg-empty-title">${config.translations.noMessages}</h4>
                            <p class="text-muted mt-2 admin-chat-msg-empty-subtitle">${config.translations.noMessageSelectedDesc}</p>
                        </div>
                    `);
                    return;
                }

                messages.forEach(function(message) {
                    const isSent = message.sender_id == currentUserId;
                    const messageTime = message.created_at ? formatTime(message.created_at) : '';
                    
                    let messageContent = '';
                    if (message.message) {
                        messageContent = `<div>${escapeHtml(message.message)}</div>`;
                    }
                    if (message.file) {
                        const baseUrl = (typeof window.baseurl !== 'undefined' ? window.baseurl : window.location.origin + '/').replace(/\/$/, '');
                        const fileUrl = message.file.startsWith('http') ? message.file : baseUrl + '/' + message.file.replace(/^\//, '');
                        messageContent += `<div class="mt-2"><img src="${fileUrl}" alt="Image" class="admin-chat-msg-image" onclick="window.open('${fileUrl}', '_blank')"></div>`;
                    }
                    if (message.audio) {
                        const baseUrl = (typeof window.baseurl !== 'undefined' ? window.baseurl : window.location.origin + '/').replace(/\/$/, '');
                        const audioUrl = message.audio.startsWith('http') ? message.audio : baseUrl + '/' + message.audio.replace(/^\//, '');
                        messageContent += `<div class="mt-2"><audio controls><source src="${audioUrl}" type="audio/mpeg"></audio></div>`;
                    }

                    let messageHtml = '';
                    if (isSent) {
                        const userProfile = '{{ Auth::user()->profile}}';
                        messageHtml = `
                            <div class="d-flex justify-content-end mb-3 align-items-end admin-chat-msg-row">
                                <button class="btn btn-sm btn-link text-danger admin-chat-msg-delete-btn" onclick="window.adminChatDeleteMessage(${message.id})" title="{{ __('Delete') }}">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                                <div class="d-flex flex-column align-items-end admin-chat-max-w-85">
                                    <div class="message-bubble message-sent">
                                        <span>${messageContent}</span>
                                    </div>
                                    <div class="message-time mt-1">${messageTime}</div>
                                </div>
                                <img src="${userProfile}"
                                    alt="${escapeHtml(userName)}"
                                    class="rounded-circle me-2 chat-msg-avatar"
                                    onerror="this.src='${config.placeholderImage}'">
                            </div>
                        `;
                    } else {
                        messageHtml = `
                            <div class="d-flex justify-content-start mb-3 align-items-end">
                                <img src="${safeUserImage}" 
                                    alt="${escapeHtml(userName)}" 
                                    class="rounded-circle me-2 chat-msg-avatar" 
                                    onerror="this.src='${config.placeholderImage}'">
                                
                                <div class="d-flex flex-column admin-chat-max-w-85">
                                    <div class="message-bubble message-received">
                                        <span>${messageContent}</span>
                                    </div>
                                    <div class="message-time mt-1">${messageTime}</div>
                                </div>
                            </div>
                        `;
                    }
                    container.append(messageHtml);
                });

                scrollToBottom();
            }

            function sendMessage() {
                if (!selectedChatId) {
                    showErrorToast(config.translations.selectChatFirst);
                    return;
                }

                const formData = new FormData();
                formData.append('item_offer_id', selectedChatId);
                formData.append('message', $('#message-input').val());
                
                const fileInput = $('#file-input')[0];
                if (fileInput.files.length > 0) {
                    formData.append('file', fileInput.files[0]);
                }

                $.ajax({
                    url: config.routes.sendMessage,
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.error === false) {
                            $('#message-input').val('');
                            $('#file-input').val('');
                            if (!messagesLoading) {
                                loadMessages(selectedChatId, true);
                            }
                            if (selectedProductId) {
                                loadChatList(selectedProductId, false);
                            }
                            // Refresh product list so the item moves to first position
                            productsPage = 1;
                            productsHasMore = true;
                            loadProducts(productsSearch, false);
                        }else{
                            showErrorToast(response.message || config.translations.failedSend);
                        }
                    },
                    error: function(xhr) {
                        const error = xhr.responseJSON?.message || config.translations.failedSend;
                        showErrorToast(error);
                    }
                });
            }

            function formatTime(dateString) {
                const date = new Date(dateString);
                const hours = date.getHours();
                const minutes = date.getMinutes();
                const ampm = hours >= 12 ? 'PM' : 'AM';
                const displayHours = hours % 12 || 12;
                const displayMinutes = minutes < 10 ? '0' + minutes : minutes;
                return `${displayHours}:${displayMinutes} ${ampm}`;
            }

            function scrollToBottom() {
                const container = $('#chat-messages');
                setTimeout(() => {
                    container.scrollTop(container[0].scrollHeight);
                }, 100);
            }

            window.adminChatDeleteChat = function() {
                if (!selectedChatId) return;

                if (!confirm(config.translations.confirmDeleteChat)) return;

                $.ajax({
                    url: config.routes.deleteChat,
                    method: 'POST',
                    data: { item_offer_id: selectedChatId },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.error === false) {
                            showSuccessToast(config.translations.chatDeleted);
                            selectedChatId = null;
                            currentChatId = null;

                            // Reset chat window
                            $('#chat-header').removeClass('d-flex').addClass('d-none');
                            $('#chat-messages').addClass('d-flex flex-column align-items-center justify-content-center');
                            $('#chat-messages').html(`
                                <div class="text-center p-4">
                                    <img src="${config.images.emptyMessages}" alt="${config.translations.noMessageSelectedTitle}" class="admin-chat-msg-empty-icon">
                                    <h4 class="admin-chat-msg-empty-title">${config.translations.noMessageSelectedTitle}</h4>
                                    <p class="text-muted mt-2 admin-chat-msg-empty-subtitle">${config.translations.noMessageSelectedDesc}</p>
                                </div>
                            `);

                            // Reload chat list and products
                            if (selectedProductId) {
                                chatsPage = 1;
                                chatsHasMore = true;
                                chatsLoading = false;
                                loadChatList(selectedProductId, false);
                            }
                            productsPage = 1;
                            productsHasMore = true;
                            loadProducts(productsSearch, false);
                        } else {
                            showErrorToast(response.message || config.translations.failedDeleteChat);
                        }
                    },
                    error: function(xhr) {
                        const error = xhr.responseJSON?.message || config.translations.failedDeleteChat;
                        showErrorToast(error);
                    }
                });
            };

            window.adminChatDeleteMessage = function(messageId) {
                if (!selectedChatId || !messageId) return;

                if (!confirm(config.translations.confirmDeleteMessage)) return;

                $.ajax({
                    url: config.routes.deleteMessages,
                    method: 'POST',
                    data: {
                        item_offer_id: selectedChatId,
                        message_ids: [messageId]
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.error === false) {
                            showSuccessToast(config.translations.messageDeleted);
                            // Force reload messages
                            messagesLoading = false;
                            loadMessages(selectedChatId, false);
                            // Also refresh chat list to update last message preview
                            if (selectedProductId) {
                                loadChatList(selectedProductId, false);
                            }
                        } else {
                            showErrorToast(response.message || config.translations.failedDeleteMessage);
                        }
                    },
                    error: function(xhr) {
                        const error = xhr.responseJSON?.message || config.translations.failedDeleteMessage;
                        showErrorToast(error);
                    }
                });
            };

            function escapeHtml(text) {
                const map = {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                };
                return text.replace(/[&<>"']/g, m => map[m]);
            }
        })();
    </script>
@endsection
