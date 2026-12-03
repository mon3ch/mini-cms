# Session 14 - Défi

- Connexion enregistre le jeton toute seule : oui.
- Créer un article répond 201 sans copier le jeton : oui, la collection hérite de son authentification Bearer.
- Le fichier exporté ne contient aucun jeton : oui, la variable `token` est exportée vide et le script la remplit après Connexion.

1. Le dépôt est public. Que risquez-vous si le fichier exporté contient un jeton, et comment l'annuler ?

   N'importe qui pourrait agir en mon nom jusqu'à sa révocation ; les jetons Sanctum n'expirent pas par défaut. Je peux appeler `/api/logout` avec ce jeton ou supprimer sa ligne dans `personal_access_tokens`.

2. Pourquoi les écritures de l'API passent-elles par les Form Requests et `PostPolicy` plutôt que par des règles écrites dans `Api\PostController` ?

   Le site et l'API partagent les mêmes règles et autorisations. Une modification de la Policy s'applique aux deux portes et évite qu'elles divergent.
