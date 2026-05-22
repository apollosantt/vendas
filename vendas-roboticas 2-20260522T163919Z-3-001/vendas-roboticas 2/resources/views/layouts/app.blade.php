    <!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title')</title>
</head>
<body>
<h1>Meu Sistema</h1>
<nav>
<a href="/">Home</a> |
<a href="/sobre">Sobre</a> |
<a href="/contato">Contato</a>
</nav>
<hr>
@yield('conteudo')
<hr>
<footer>
<p>© 2026 - Meu Sistema - aluno</p>
</footer>
</body>
</html>