<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titre', 'Mini-Boutique')</title>

    {{-- CSS minimal, intégré directement : aucun outil à installer. --}}
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, Arial, sans-serif; margin: 0; background: #f4f6fb; color: #1f2430; }
        header { background: #0B2447; color: #fff; padding: 16px 24px; }
        .entete { max-width: 1000px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
        .marque { color: #fff; text-decoration: none; font-weight: 700; font-size: 20px; }
        .marque span { display: block; font-size: 13px; font-weight: 400; opacity: .8; margin-top: 2px; }
        nav { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
        nav a, nav button { color: #fff; text-decoration: none; font-size: 14px; font-weight: 600; border: 1px solid rgba(255,255,255,.35); border-radius: 999px; padding: 8px 13px; background: transparent; cursor: pointer; }
        nav a.principal { background: #fff; color: #0B2447; border-color: #fff; }
        nav form { margin: 0; }
        main { max-width: 1000px; margin: 0 auto; padding: 24px 16px 48px; }
        h1 { font-size: 24px; margin: 8px 0 20px; }
        .grille { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 16px; }
        .carte { background: #fff; border-radius: 10px; padding: 16px; box-shadow: 0 1px 4px rgba(0,0,0,.08); }
        .carte h2 { font-size: 17px; margin: 0 0 6px; }
        .categorie { font-size: 12px; text-transform: uppercase; letter-spacing: .04em; color: #0866FF; margin: 0 0 8px; }
        .prix { font-size: 18px; font-weight: 700; margin: 8px 0; }
        .badge { display: inline-block; font-size: 12px; padding: 3px 8px; border-radius: 999px; background: #e6f4ea; color: #137333; }
        .badge.rupture { background: #fdecea; color: #b3261e; }
        .lien { display: inline-block; margin-top: 10px; color: #0866FF; text-decoration: none; font-weight: 600; }
        .lien:hover { text-decoration: underline; }
        .detail { background: #fff; border-radius: 10px; padding: 24px; box-shadow: 0 1px 4px rgba(0,0,0,.08); }
        .detail .prix { font-size: 24px; }
        .vide { background: #fff; border-radius: 10px; padding: 24px; text-align: center; }
        code { background: #eef1f6; padding: 2px 6px; border-radius: 4px; }
        footer { text-align: center; font-size: 12.5px; color: #5b6472; padding: 4px 16px 28px; }
    </style>
</head>
<body>
    <header>
        <div class="entete">
            <a class="marque" href="{{ route('produits.index') }}">Mini-Boutique
                <span>Catalogue des produits</span>
            </a>
            <nav>
                <a href="{{ route('produits.index') }}">Catalogue</a>
                @auth
                    <a href="{{ route('dashboard') }}">Tableau de bord</a>
                    <a class="principal" href="{{ route('admin.produits.index') }}">Gérer les produits</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Se déconnecter</button>
                    </form>
                @else
                    <a class="principal" href="{{ route('login') }}">Connexion admin</a>
                @endauth
            </nav>
        </div>
    </header>

    <main>
        {{-- Chaque page remplit cette zone avec @section('contenu') --}}
        @yield('contenu')
    </main>

    <footer>
        Projet réalisé par LOKOSSOU John Elie, AMEHO Fifamè Grâce, SOSSOU Almira Davina Oluwatoyi, DINLA Marcel et DJIMENOU Onésime — IFRI, Université d'Abomey-Calavi
    </footer>
</body>
</html>
