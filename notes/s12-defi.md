# Session 12 - Défi

1. Pourquoi `role` n'est-il pas dans `$fillable`, et comment le contrôleur le modifie-t-il quand même ?

Le rôle ne doit jamais pouvoir être modifié par affectation de masse depuis des données utilisateur. Le contrôleur vérifie d'abord l'autorisation, accepte uniquement un rôle validé, affecte directement l'attribut puis appelle `save()`.

2. Pourquoi le callback de `Gate::before` renvoie-t-il `null`, et non `false`, pour un auteur ?

`null` signifie que le callback ne tranche pas et laisse Laravel vérifier le Gate ou la Policy concernée. `false` refuserait définitivement l'action, y compris les actions autorisées par les règles de l'auteur.
