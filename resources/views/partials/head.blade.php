<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ ($title ?? null) ? $title.' — Mnemo' : 'Mnemo — La mémoire de ton IA' }}</title>
<meta name="description" content="Mnemo donne une mémoire persistante à ton assistant IA. Un cerveau par projet, branché en MCP, accessible partout. Open source et 100% gratuit.">
<link rel="icon" href="{{ asset('logo.svg') }}" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=inter:400,500,600|sora:400,500,600,700|jetbrains-mono:400,500" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
