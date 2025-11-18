/**
 * Chat Debug Module
 * Frontend debugging tools for chat system
 */

class ChatDebugger {
    constructor() {
        this.debugMode = window.DEBUG_LOG || false;
        this.logs = [];
        this.maxLogs = 100;
        this.init();
    }

    init() {
        if (this.debugMode) {
            this.setupDebugUI();
            this.interceptChatSystem();
            this.startMonitoring();
        }
    }

    /**
     * Setup debug UI overlay
     */
    setupDebugUI() {
        // Create debug panel
        const debugPanel = document.createElement('div');
        debugPanel.id = 'chat-debug-panel';
        debugPanel.style.cssText = `
            position: fixed;
            top: 10px;
            right: 10px;
            width: 300px;
            max-height: 400px;
            background: rgba(0, 0, 0, 0.9);
            color: white;
            padding: 10px;
            border-radius: 8px;
            font-family: monospace;
            font-size: 12px;
            z-index: 10000;
            overflow-y: auto;
            display: none;
        `;

        debugPanel.innerHTML = `
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                <strong>Chat Debug</strong>
                <button id="debug-toggle" style="background: #007bff; color: white; border: none; padding: 2px 6px; border-radius: 3px; cursor: pointer;">Hide</button>
            </div>
            <div id="debug-logs" style="max-height: 300px; overflow-y: auto;"></div>
            <div style="margin-top: 10px; display: flex; gap: 5px;">
                <button id="debug-clear" style="background: #dc3545; color: white; border: none; padding: 2px 6px; border-radius: 3px; cursor: pointer;">Clear</button>
                <button id="debug-export" style="background: #28a745; color: white; border: none; padding: 2px 6px; border-radius: 3px; cursor: pointer;">Export</button>
            </div>
        `;

        document.body.appendChild(debugPanel);

        // Setup event listeners
        document.getElementById('debug-toggle').addEventListener('click', () => {
            const panel = document.getElementById('chat-debug-panel');
            const button = document.getElementById('debug-toggle');
            if (panel.style.display === 'none') {
                panel.style.display = 'block';
                button.textContent = 'Hide';
            } else {
                panel.style.display = 'none';
                button.textContent = 'Show';
            }
        });

        document.getElementById('debug-clear').addEventListener('click', () => {
            this.clearLogs();
        });

        document.getElementById('debug-export').addEventListener('click', () => {
            this.exportLogs();
        });

        // Add keyboard shortcut (Ctrl+Shift+D)
        document.addEventListener('keydown', (e) => {
            if (e.ctrlKey && e.shiftKey && e.key === 'D') {
                e.preventDefault();
                const panel = document.getElementById('chat-debug-panel');
                panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
            }
        });
    }

    /**
     * Intercept chat system calls
     */
    interceptChatSystem() {
        // Intercept fetch calls to chat endpoints
        const originalFetch = window.fetch;
        window.fetch = async (...args) => {
            const [url, options] = args;
            
            if (url.includes('/chat/')) {
                this.log('API Call', {
                    url: url,
                    method: options?.method || 'GET',
                    body: options?.body,
                    timestamp: new Date().toISOString()
                });

                try {
                    const response = await originalFetch(...args);
                    
                    // Clone response to read body without consuming it
                    const responseClone = response.clone();
                    const responseData = await responseClone.json().catch(() => null);
                    
                    this.log('API Response', {
                        url: url,
                        status: response.status,
                        statusText: response.statusText,
                        data: responseData,
                        timestamp: new Date().toISOString()
                    });

                    return response;
                } catch (error) {
                    this.log('API Error', {
                        url: url,
                        error: error.message,
                        timestamp: new Date().toISOString()
                    });
                    throw error;
                }
            }

            return originalFetch(...args);
        };

        // Intercept WebSocket messages
        if (window.chatSystem && window.chatSystem.ws) {
            const originalOnMessage = window.chatSystem.ws.onmessage;
            window.chatSystem.ws.onmessage = (event) => {
                try {
                    const message = JSON.parse(event.data);
                    this.log('WebSocket Message', {
                        type: message.type,
                        data: message,
                        timestamp: new Date().toISOString()
                    });
                } catch (error) {
                    this.log('WebSocket Error', {
                        error: error.message,
                        rawData: event.data,
                        timestamp: new Date().toISOString()
                    });
                }

                if (originalOnMessage) {
                    originalOnMessage.call(window.chatSystem.ws, event);
                }
            };
        }
    }

    /**
     * Start monitoring chat system state
     */
    startMonitoring() {
        setInterval(() => {
            if (window.chatSystem) {
                this.log('System State', {
                    conversations: window.chatSystem.state.conversations.length,
                    currentConversationId: window.chatSystem.state.currentConversationId,
                    isConnected: window.chatSystem.state.isConnected,
                    timestamp: new Date().toISOString()
                });
            }
        }, 30000); // Every 30 seconds
    }

    /**
     * Log debug information
     */
    log(type, data) {
        const logEntry = {
            id: Date.now() + Math.random(),
            type: type,
            data: data,
            timestamp: new Date().toLocaleString()
        };

        this.logs.unshift(logEntry);
        
        // Keep only last maxLogs entries
        if (this.logs.length > this.maxLogs) {
            this.logs = this.logs.slice(0, this.maxLogs);
        }

        this.updateDebugUI();
    }

    /**
     * Update debug UI with latest logs
     */
    updateDebugUI() {
        const logsContainer = document.getElementById('debug-logs');
        if (!logsContainer) return;

        const logsHtml = this.logs.map(log => {
            const dataStr = typeof log.data === 'object' ? JSON.stringify(log.data, null, 2) : log.data;
            return `
                <div style="margin-bottom: 8px; padding: 5px; border-left: 3px solid ${this.getLogColor(log.type)}; background: rgba(255,255,255,0.1);">
                    <div style="font-weight: bold; color: ${this.getLogColor(log.type)};">${log.type}</div>
                    <div style="font-size: 10px; color: #ccc; margin-bottom: 3px;">${log.timestamp}</div>
                    <div style="font-size: 10px; white-space: pre-wrap; max-height: 100px; overflow-y: auto;">${dataStr}</div>
                </div>
            `;
        }).join('');

        logsContainer.innerHTML = logsHtml;
    }

    /**
     * Get color for log type
     */
    getLogColor(type) {
        const colors = {
            'API Call': '#007bff',
            'API Response': '#28a745',
            'API Error': '#dc3545',
            'WebSocket Message': '#17a2b8',
            'WebSocket Error': '#dc3545',
            'System State': '#6c757d',
            'User Action': '#ffc107',
            'Debug': '#6f42c1'
        };
        return colors[type] || '#6c757d';
    }

    /**
     * Clear all logs
     */
    clearLogs() {
        this.logs = [];
        this.updateDebugUI();
    }

    /**
     * Export logs as JSON
     */
    exportLogs() {
        const dataStr = JSON.stringify(this.logs, null, 2);
        const dataBlob = new Blob([dataStr], { type: 'application/json' });
        const url = URL.createObjectURL(dataBlob);
        
        const link = document.createElement('a');
        link.href = url;
        link.download = `chat-debug-${new Date().toISOString().split('T')[0]}.json`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        URL.revokeObjectURL(url);
    }

    /**
     * Test read receipt functionality
     */
    async testReadReceipts(conversationId, userId) {
        this.log('Debug Test', `Testing read receipts for conversation ${conversationId}, user ${userId}`);
        
        try {
            // Get initial state
            const initialResponse = await fetch(`/debug/chat/test-receipts/${conversationId}/${userId}`);
            const initialData = await initialResponse.json();
            
            this.log('Debug Test Result', initialData);
            
            return initialData;
        } catch (error) {
            this.log('Debug Test Error', error.message);
            throw error;
        }
    }

    /**
     * Debug specific conversation
     */
    async debugConversation(conversationId) {
        this.log('Debug Test', `Debugging conversation ${conversationId}`);
        
        try {
            const response = await fetch(`/debug/chat/conversation/${conversationId}`);
            const data = await response.json();
            
            this.log('Debug Conversation Result', data);
            
            return data;
        } catch (error) {
            this.log('Debug Conversation Error', error.message);
            throw error;
        }
    }

    /**
     * Debug specific user
     */
    async debugUser(userId) {
        this.log('Debug Test', `Debugging user ${userId}`);
        
        try {
            const response = await fetch(`/debug/chat/user/${userId}`);
            const data = await response.json();
            
            this.log('Debug User Result', data);
            
            return data;
        } catch (error) {
            this.log('Debug User Error', error.message);
            throw error;
        }
    }

    /**
     * Generate system report
     */
    async generateReport() {
        this.log('Debug Test', 'Generating system report');
        
        try {
            const response = await fetch('/debug/chat/report');
            const data = await response.json();
            
            this.log('System Report', data);
            
            return data;
        } catch (error) {
            this.log('System Report Error', error.message);
            throw error;
        }
    }

    /**
     * Monitor badge updates
     */
    monitorBadgeUpdates() {
        const badge = document.getElementById('messagesUnreadBadge');
        if (!badge) return;

        const observer = new MutationObserver((mutations) => {
            mutations.forEach((mutation) => {
                if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                    this.log('Badge Update', {
                        textContent: badge.textContent,
                        className: badge.className,
                        isVisible: !badge.classList.contains('visually-hidden'),
                        timestamp: new Date().toISOString()
                    });
                }
            });
        });

        observer.observe(badge, {
            attributes: true,
            attributeFilter: ['class', 'style']
        });
    }

    /**
     * Monitor conversation list updates
     */
    monitorConversationList() {
        const container = document.getElementById('conversationsListSidebar');
        if (!container) return;

        const observer = new MutationObserver((mutations) => {
            mutations.forEach((mutation) => {
                if (mutation.type === 'childList') {
                    this.log('Conversation List Update', {
                        addedNodes: mutation.addedNodes.length,
                        removedNodes: mutation.removedNodes.length,
                        timestamp: new Date().toISOString()
                    });
                }
            });
        });

        observer.observe(container, {
            childList: true,
            subtree: true
        });
    }

    /**
     * Get current system state
     */
    getSystemState() {
        const state = {
            timestamp: new Date().toISOString(),
            chatSystem: window.chatSystem ? {
                isInitialized: true,
                state: window.chatSystem.state,
                config: window.chatSystem.config
            } : {
                isInitialized: false
            },
            badges: {
                messages: {
                    element: document.getElementById('messagesUnreadBadge'),
                    text: document.getElementById('messagesUnreadBadge')?.textContent,
                    visible: !document.getElementById('messagesUnreadBadge')?.classList.contains('visually-hidden')
                }
            },
            conversations: {
                container: document.getElementById('conversationsListSidebar'),
                count: document.querySelectorAll('.conversation-item-sidebar').length,
                unreadCount: document.querySelectorAll('.unread-badge-sidebar').length
            }
        };

        this.log('System State Snapshot', state);
        return state;
    }
}

// Initialize debugger when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    if (window.DEBUG_LOG) {
        window.chatDebugger = new ChatDebugger();
        
        // Add global debug functions
        window.debugChat = {
            testReadReceipts: (convId, userId) => window.chatDebugger.testReadReceipts(convId, userId),
            debugConversation: (convId) => window.chatDebugger.debugConversation(convId),
            debugUser: (userId) => window.chatDebugger.debugUser(userId),
            generateReport: () => window.chatDebugger.generateReport(),
            getSystemState: () => window.chatDebugger.getSystemState(),
            log: (type, data) => window.chatDebugger.log(type, data)
        };

        console.log('Chat Debugger initialized. Use window.debugChat for debugging functions.');
    }
});

// Export for module use
window.ChatDebugger = ChatDebugger;
