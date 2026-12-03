# Session 11 - Défi

- La page `/mes-articles` est protégée par `auth` et récupère les articles via la relation de l'utilisateur connecté. Elle inclut ses brouillons sans exposer les articles des autres auteurs.
- La case « Se souvenir de moi » transmet un booléen à `Auth::attempt`; `remember` reste séparé des identifiants validés.
- Les tests vérifient l'accès invité, l'isolation des articles et la création du jeton de mémorisation.

1. Pourquoi ne pas récupérer les articles avec une requête globale filtrée ensuite dans la vue ?

La relation `$user->posts()` limite les résultats en base à l'auteur connecté et garde la règle d'accès dans la couche de données.

2. Pourquoi le champ `remember` n'est-il pas ajouté aux règles de `LoginRequest` ?

Ce n'est pas un identifiant. Le contrôleur le lit comme un booléen séparément des champs validés pour authentifier l'utilisateur.
