<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{isset($title) ? $title : "Page en cours"}}</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" type="image/svg+xml" href="{{ Vite::asset('resources/images/Logo_cuborama_aplats.svg') }}">

@vite(["resources/css/normalize.css", 'resources/css/app.css', 'resources/js/app.js'])
@fonts()
</head>
<body>
<x-layout.header/>

<main>
    @yield("contenu")
</main>

<x-layout.footer/>
</body>
</html>
