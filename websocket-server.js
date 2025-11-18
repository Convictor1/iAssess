const WebSocket = require('ws');
const mysql = require('mysql2/promise');
const http = require('http');
const url = require('url');
require('dotenv').config({ path: './websocket.env' });

class NotificationWebSocketServer {
    constructor() {
        this.port = process.env.WS_PORT || 8082;
        this.dbConfig = {
            host: process.env.DB_HOST || 'localhost',
            user: process.env.DB_USERNAME || 'root',
            password: process.env.DB_PASSWORD || '',
            database: process.env.DB_DATABASE || 'iassess_db',
            charset: 'utf8mb4'
        };
        this.clients = new Map(); // userId -> Set of WebSocket connections
        this.wss = null;
        this.httpServer = null;
        this.dbConnection = null;
        this.lastNotificationCheck = new Map(); // userId -> timestamp
        this.heartbeatInterval = null;
    }

    async start() {
        try {
            // Initialize database connection
            this.dbConnection = await mysql.createConnection(this.dbConfig);
            console.log('Database connected successfully');

            // Create HTTP server for receiving notifications from PHP
            this.httpServer = http.createServer((req, res) => {
                this.handleHttpRequest(req, res);
            });

            // Create WebSocket server
            this.wss = new WebSocket.Server({ 
                server: this.httpServer,
                verifyClient: this.verifyClient.bind(this)
            });

            this.wss.on('connection', this.handleConnection.bind(this));
            
            this.httpServer.listen(this.port, () => {
                console.log(`WebSocket server running on port ${this.port}`);
            });
            
            // Start notification polling
            this.startNotificationPolling();
            // Start heartbeat to detect broken connections
            this.startHeartbeat();
            
            // Handle graceful shutdown
            process.on('SIGINT', () => this.shutdown());
            process.on('SIGTERM', () => this.shutdown());
            
        } catch (error) {
            console.error('Failed to start WebSocket server:', error);
            process.exit(1);
        }
    }

    handleHttpRequest(req, res) {
        const parsedUrl = url.parse(req.url, true);
        
        // Enable CORS
        res.setHeader('Access-Control-Allow-Origin', '*');
        res.setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS');
        res.setHeader('Access-Control-Allow-Headers', 'Content-Type');
        
        if (req.method === 'OPTIONS') {
            res.writeHead(200);
            res.end();
            return;
        }

        if (parsedUrl.pathname === '/health' && req.method === 'GET') {
            res.writeHead(200, { 'Content-Type': 'application/json' });
            res.end(JSON.stringify({
                ok: true,
                port: this.port,
                clients: [...this.clients.keys()].length,
                timestamp: Date.now()
            }));
            return;
        } else if (parsedUrl.pathname === '/notify' && req.method === 'POST') {
            let body = '';
            req.on('data', chunk => {
                body += chunk.toString();
            });
            
            req.on('end', () => {
                try {
                    const data = JSON.parse(body);
                    this.handleNotificationFromPHP(data);
                    res.writeHead(200, { 'Content-Type': 'application/json' });
                    res.end(JSON.stringify({ success: true }));
                } catch (error) {
                    console.error('Error handling notification:', error);
                    res.writeHead(400, { 'Content-Type': 'application/json' });
                    res.end(JSON.stringify({ success: false, error: error.message }));
                }
            });
        } else {
            res.writeHead(404);
            res.end('Not found');
        }
    }

    startHeartbeat() {
        const interval = parseInt(process.env.WS_HEARTBEAT_MS || '30000', 10);
        this.heartbeatInterval = setInterval(() => {
            this.wss?.clients?.forEach((ws) => {
                if (ws.isAlive === false) {
                    try { ws.terminate(); } catch (_) {}
                    return;
                }
                ws.isAlive = false;
                try { ws.ping(() => {}); } catch (_) {}
            });
        }, interval);
        this.wss?.on('connection', (ws) => {
            ws.isAlive = true;
            ws.on('pong', () => { ws.isAlive = true; });
        });
    }

    async handleNotificationFromPHP(data) {
        if (data.type === 'broadcast_notification' && data.userId && data.notification) {
            await this.broadcastNotification(data.userId, data.notification);
        } else if (data.type === 'update_count' && data.userId) {
            await this.updateNotificationCount(data.userId);
        }
    }

    verifyClient(info) {
        // For development, allow all connections
        // In production, you might want to verify tokens here
        return true;
    }

    handleConnection(ws, request) {
        console.log('New WebSocket connection');
        
        ws.on('message', (data) => {
            try {
                const message = JSON.parse(data.toString());
                this.handleMessage(ws, message);
            } catch (error) {
                console.error('Invalid message format:', error);
                this.sendError(ws, 'Invalid message format');
            }
        });

        ws.on('close', () => {
            this.removeClient(ws);
            console.log('WebSocket connection closed');
        });

        ws.on('error', (error) => {
            console.error('WebSocket error:', error);
            this.removeClient(ws);
        });

        // Send initial connection confirmation
        this.sendMessage(ws, {
            type: 'connected',
            message: 'WebSocket connected successfully'
        });
    }

    handleMessage(ws, message) {
        switch (message.type) {
            case 'authenticate':
                this.authenticateClient(ws, message.userId, message.role);
                break;
            case 'ping':
                this.sendMessage(ws, { type: 'pong', timestamp: Date.now() });
                break;
            default:
                this.sendError(ws, 'Unknown message type');
        }
    }

    authenticateClient(ws, userId, role) {
        if (!userId || !role) {
            this.sendError(ws, 'Invalid authentication data');
            return;
        }

        // Store client connection
        if (!this.clients.has(userId)) {
            this.clients.set(userId, new Set());
        }
        this.clients.get(userId).add(ws);
        
        // Store user info on the connection
        ws.userId = userId;
        ws.role = role;
        
        console.log(`Client authenticated: User ${userId} (${role})`);
        
        this.sendMessage(ws, {
            type: 'authenticated',
            userId: userId,
            role: role
        });

        // Send current unread count
        this.sendUnreadCount(ws, userId);
    }

    removeClient(ws) {
        if (ws.userId && this.clients.has(ws.userId)) {
            const userClients = this.clients.get(ws.userId);
            userClients.delete(ws);
            
            if (userClients.size === 0) {
                this.clients.delete(ws.userId);
            }
        }
    }

    async sendUnreadCount(ws, userId) {
        try {
            const [rows] = await this.dbConnection.execute(
                'SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0',
                [userId]
            );
            
            const count = rows[0]?.count || 0;
            
            this.sendMessage(ws, {
                type: 'notification_count',
                count: count
            });
        } catch (error) {
            console.error('Error getting unread count:', error);
        }
    }

    async sendNewNotification(ws, notification) {
        this.sendMessage(ws, {
            type: 'new_notification',
            notification: notification
        });
    }

    async broadcastToUser(userId, message) {
        const userClients = this.clients.get(userId);
        if (userClients) {
            for (const client of userClients) {
                if (client.readyState === WebSocket.OPEN) {
                    this.sendMessage(client, message);
                }
            }
        }
    }

    async broadcastNotification(userId, notification) {
        await this.broadcastToUser(userId, {
            type: 'new_notification',
            notification: notification
        });
        
        // Also update the count
        await this.updateNotificationCount(userId);
    }

    async updateNotificationCount(userId) {
        await this.broadcastToUser(userId, {
            type: 'notification_count_update',
            count: await this.getUnreadCount(userId)
        });
    }

    async getUnreadCount(userId) {
        try {
            const [rows] = await this.dbConnection.execute(
                'SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0',
                [userId]
            );
            return rows[0]?.count || 0;
        } catch (error) {
            console.error('Error getting unread count:', error);
            return 0;
        }
    }

    startNotificationPolling() {
        // Poll for new notifications every 5 seconds
        setInterval(async () => {
            try {
                await this.checkForNewNotifications();
            } catch (error) {
                console.error('Error polling notifications:', error);
            }
        }, 5000);
    }

    async checkForNewNotifications() {
        if (this.clients.size === 0) return;

        for (const [userId, clients] of this.clients) {
            try {
                const lastCheck = this.lastNotificationCheck.get(userId) || new Date(0);
                
                const [rows] = await this.dbConnection.execute(
                    'SELECT * FROM notifications WHERE user_id = ? AND created_at > ? ORDER BY created_at DESC LIMIT 10',
                    [userId, lastCheck]
                );

                if (rows.length > 0) {
                    // Update last check time
                    this.lastNotificationCheck.set(userId, new Date());
                    
                    // Send new notifications to all user's clients
                    for (const notification of rows) {
                        await this.broadcastNotification(userId, notification);
                    }
                }
            } catch (error) {
                console.error(`Error checking notifications for user ${userId}:`, error);
            }
        }
    }

    sendMessage(ws, message) {
        if (ws.readyState === WebSocket.OPEN) {
            ws.send(JSON.stringify(message));
        }
    }

    sendError(ws, error) {
        this.sendMessage(ws, {
            type: 'error',
            message: error
        });
    }

    async shutdown() {
        console.log('Shutting down WebSocket server...');
        
        if (this.dbConnection) {
            await this.dbConnection.end();
        }
        
        if (this.httpServer) {
            if (this.heartbeatInterval) clearInterval(this.heartbeatInterval);
            this.httpServer.close(() => {
                console.log('WebSocket server closed');
                process.exit(0);
            });
        } else {
            process.exit(0);
        }
    }
}

// Start the server
const server = new NotificationWebSocketServer();
server.start().catch(error => {
    console.error('Failed to start server:', error);
    process.exit(1);
});