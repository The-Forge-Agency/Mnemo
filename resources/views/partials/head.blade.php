<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ ($title ?? null) ? $title.' — Mnemo' : 'Mnemo — La mémoire de ton IA' }}</title>
<meta name="description" content="Mnemo donne une mémoire persistante à ton assistant IA. Un cerveau par projet, branché en MCP, accessible partout. Open source et 100% gratuit.">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Mnemo">
<meta property="og:title" content="{{ ($title ?? null) ? $title.' — Mnemo' : 'Mnemo — La mémoire de ton IA' }}">
<meta property="og:description" content="Un serveur MCP qui donne une mémoire persistante à ton IA. Un cerveau par projet, même URL sur toutes tes machines. Open source & gratuit.">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ asset('og.png') }}">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="{{ asset('logo.svg') }}" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=inter:400,500,600|sora:400,500,600,700|jetbrains-mono:400,500" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
