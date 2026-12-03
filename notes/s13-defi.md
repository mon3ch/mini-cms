# Session 13 - Défi

- La liste et le détail renvoient les tags comme noms, uniquement quand la relation est chargée.
- `body` apparaît dans `api.posts.show`, mais pas dans `api.posts.index`.
- Les tests API vérifient le chargement anticipé de l'auteur, de la catégorie et des tags.

1. Pourquoi ne pas envoyer `body` dans la liste, et qui en profite ?

La liste reste légère, se transfère plus vite et consomme moins de données. Le client ne télécharge le texte complet que lorsque la personne ouvre l'article.

2. Un brouillon renvoie 403. Quel avantage aurait un 404 pour un brouillon ?

Un 404 ne révèle pas l'existence d'un brouillon à partir de son identifiant, contrairement au 403. Le site et l'API gardent toutefois la même règle d'autorisation dans la `PostPolicy`.
