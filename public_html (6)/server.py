import http.server
import socketserver
import json
import urllib.request
from urllib.parse import urlparse, parse_qs

PORT = 8000
API_KEY = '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'

class MyHTTPRequestHandler(http.server.SimpleHTTPRequestHandler):
    def do_POST(self):
        if self.path == '/pfp-api.php':
            content_length = int(self.headers['Content-Length'])
            post_data = self.rfile.read(content_length)
            
            try:
                # Forward request to OpenRouter API
                data = json.loads(post_data.decode('utf-8'))
                
                req = urllib.request.Request(
                    'https://openrouter.ai/api/v1/chat/completions',
                    data=json.dumps(data).encode('utf-8'),
                    headers={
                        'Authorization': f'Bearer {API_KEY}',
                        'Content-Type': 'application/json',
                        'HTTP-Referer': self.headers.get('Referer', 'http://localhost:8000'),
                        'X-Title': 'The Pumpfun Company PFP Generator'
                    },
                    method='POST'
                )
                
                with urllib.request.urlopen(req, timeout=60) as response:
                    response_data = response.read()
                    
                    self.send_response(200)
                    self.send_header('Content-Type', 'application/json')
                    self.send_header('Access-Control-Allow-Origin', '*')
                    self.end_headers()
                    self.wfile.write(response_data)
                    
            except Exception as e:
                error_response = json.dumps({'error': str(e)})
                self.send_response(500)
                self.send_header('Content-Type', 'application/json')
                self.send_header('Access-Control-Allow-Origin', '*')
                self.end_headers()
                self.wfile.write(error_response.encode('utf-8'))
        else:
            self.send_error(404)
    
    def do_OPTIONS(self):
        self.send_response(200)
        self.send_header('Access-Control-Allow-Origin', '*')
        self.send_header('Access-Control-Allow-Methods', 'POST, OPTIONS')
        self.send_header('Access-Control-Allow-Headers', 'Content-Type')
        self.end_headers()

with socketserver.TCPServer(("", PORT), MyHTTPRequestHandler) as httpd:
    print(f"Server running at http://localhost:{PORT}/")
    print(f"Open: http://localhost:{PORT}/index.html")
    httpd.serve_forever()
