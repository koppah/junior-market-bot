<!doctype html>
<html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Connexion · Junior Market Bot</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="min-h-screen bg-slate-950 text-white flex items-center justify-center p-5">
<div class="w-full max-w-md rounded-3xl border border-white/10 bg-slate-900 p-8 shadow-2xl">
<div class="mb-7"><div class="mb-4 inline-flex rounded-xl bg-blue-500/15 px-3 py-2 text-blue-300">✦ Junior Digital</div><h1 class="text-3xl font-black">Junior Market <span class="text-blue-400">Bot</span></h1><p class="mt-2 text-slate-400">Connecte-toi à ton espace d’administration.</p></div>
@if($errors->any())<div class="mb-4 rounded-xl border border-red-500/30 bg-red-500/10 p-3 text-sm text-red-200">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('login.submit') }}" class="space-y-4">@csrf
<label class="block text-sm text-slate-300">Mot de passe administrateur<input name="password" type="password" required autofocus class="mt-2 w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 outline-none focus:border-blue-400"></label>
<button class="w-full rounded-xl bg-blue-600 px-4 py-3 font-bold hover:bg-blue-500">Se connecter</button></form>
<p class="mt-6 text-xs text-slate-500">Accès réservé à l’administrateur autorisé.</p></div></body></html>
